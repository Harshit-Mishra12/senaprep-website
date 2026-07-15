import os
import zipfile
import paramiko

HOST = '173.212.213.153'
PORT = 22
USERNAME = 'root'
PASSWORD = 'Boxinall@325'

LOCAL_DIR = os.path.dirname(os.path.abspath(__file__))
ZIP_FILE_NAME = 'deploy.zip'
ZIP_LOCAL_PATH = os.path.join(LOCAL_DIR, ZIP_FILE_NAME)

REMOTE_ZIP_PATH = '/home/senaprep.in/deploy.zip'
REMOTE_TARGET = '/home/senaprep.in/admin.senaprep.in'
REMOTE_TEMP = '/home/senaprep.in/admin.senaprep.in_temp'
REMOTE_OLD = '/home/senaprep.in/admin.senaprep.in_old'

PROJECT_USER = "senap5329"

EXCLUDE_DIRS = {
    '.git',
    'node_modules',
    'public/uploads',
    'public/uploads2',
    'public/storage'
}

EXCLUDE_FILES = {
    'deploy_now.py',
    'inspect_vps.py',
    'db.sql',
    ZIP_FILE_NAME
}



def should_exclude(rel_path):
    rel_path = rel_path.replace("\\", "/")

    if rel_path in EXCLUDE_FILES:
        return True

    for d in EXCLUDE_DIRS:
        if rel_path == d or rel_path.startswith(d + "/"):
            return True

    # Exclude local log files
    if rel_path.startswith("storage/logs/") and rel_path.endswith(".log"):
        return True

    # Exclude dynamic cached/session files while keeping the gitignore files for structure
    if rel_path.startswith("storage/framework/cache/") and not rel_path.endswith(".gitignore"):
        return True
    if rel_path.startswith("storage/framework/sessions/") and not rel_path.endswith(".gitignore"):
        return True
    if rel_path.startswith("storage/framework/views/") and not rel_path.endswith(".gitignore"):
        return True

    return False


def build_zip():

    print("Creating deployment zip...")

    file_count = 0

    # Use compresslevel=1 for super-fast compression (only ~12 seconds instead of minutes!)
    with zipfile.ZipFile(
        ZIP_LOCAL_PATH,
        'w',
        zipfile.ZIP_DEFLATED,
        compresslevel=1
    ) as zipf:

        for root, dirs, files in os.walk(LOCAL_DIR):

            dirs[:] = [
                d for d in dirs
                if not should_exclude(
                    os.path.relpath(
                        os.path.join(root, d),
                        LOCAL_DIR
                    )
                )
            ]

            for file in files:

                local_path = os.path.join(root, file)

                rel_path = os.path.relpath(
                    local_path,
                    LOCAL_DIR
                )

                if should_exclude(rel_path):
                    continue

                # Ensure ZIP path separator is always forward slash for standard Linux unzipping
                zipf.write(local_path, rel_path.replace("\\", "/"))

                file_count += 1

                if file_count % 500 == 0:
                    print(f"{file_count} files packed")

    print(
        f"ZIP ready "
        f"({file_count} files)"
    )


def main():

    print("STARTING DEPLOY")

    build_zip()

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(
        paramiko.AutoAddPolicy()
    )

    try:

        ssh.connect(
            HOST,
            port=PORT,
            username=USERNAME,
            password=PASSWORD,
            timeout=180
        )

        print("SSH Connected")

        # Optimize SSH Transport for large file transfers (disabled overrides causing connection resets)
        # transport = ssh.get_transport()
        # if transport:
        #     transport.window_size = 16 * 1024 * 1024
        #     transport.packetizer.REKEY_BYTES = 2**30
        #     transport.packetizer.REKEY_PACKETS = 2**30

        sftp = ssh.open_sftp()
        sftp.get_channel().settimeout(180.0)

        print("Uploading zip...")

        # Monitor upload progress in real-time
        last_pct = [0.0]
        def progress_callback(sent, total):
            pct = (sent / total) * 100
            if pct - last_pct[0] >= 5.0 or sent == total: # print every 5%
                print(f"Uploaded {sent / (1024*1024):.1f}MB / {total / (1024*1024):.1f}MB ({pct:.1f}%)", flush=True)
                last_pct[0] = pct

        sftp.put(
            ZIP_LOCAL_PATH,
            REMOTE_ZIP_PATH,
            callback=progress_callback
        )

        sftp.close()

        if os.path.exists(ZIP_LOCAL_PATH):
            try:
                os.remove(ZIP_LOCAL_PATH)
            except Exception as remove_error:
                print(f"Could not remove local zip: {remove_error}")

        deploy_script = f'''
set -e

echo "Prepare temp"

rm -rf {REMOTE_TEMP}

mkdir -p {REMOTE_TEMP}

echo "Extract"

unzip -q {REMOTE_ZIP_PATH} -d {REMOTE_TEMP}

rm -f {REMOTE_ZIP_PATH}

cd {REMOTE_TEMP}

echo "Laravel setup"

# Re-link storage correctly, cleaning any broken Windows symlinks
rm -rf {REMOTE_TEMP}/public/storage || true
php artisan storage:link || true

# Register legacy migrations in database
php register_migrations.php || true
rm -f register_migrations.php || true

php artisan migrate --force || true

php artisan db:seed --class=PsychologicalPlansSeeder --force || true

echo "Preserve uploads and uploads2"
mkdir -p {REMOTE_TEMP}/public/uploads
mkdir -p {REMOTE_TEMP}/public/uploads2
mkdir -p {REMOTE_TEMP}/storage/app/public

if [ -d "{REMOTE_TARGET}/public/uploads" ]; then
    cp -rp {REMOTE_TARGET}/public/uploads/. {REMOTE_TEMP}/public/uploads/ || true
fi

if [ -d "{REMOTE_TARGET}/public/uploads2" ]; then
    cp -rp {REMOTE_TARGET}/public/uploads2/. {REMOTE_TEMP}/public/uploads2/ || true
fi

if [ -d "{REMOTE_TARGET}/storage/app/public" ]; then
    cp -rp {REMOTE_TARGET}/storage/app/public/. {REMOTE_TEMP}/storage/app/public/ || true
fi

echo "Atomic swap"

if [ -d "{REMOTE_TARGET}" ]; then
    mv {REMOTE_TARGET} {REMOTE_OLD}
fi

mv {REMOTE_TEMP} {REMOTE_TARGET}

rm -rf {REMOTE_OLD}

cd {REMOTE_TARGET}

# Re-link storage correctly post-swap to point to final destination
rm -rf public/storage || true
php artisan storage:link || true

echo "Permissions"

chown -R {PROJECT_USER}:{PROJECT_USER} .

find . -type d -exec chmod 755 {{}} \\;

find . -type f -exec chmod 644 {{}} \\;

chmod -R 775 storage

chmod -R 775 bootstrap/cache

echo "Laravel optimize"

php artisan optimize:clear || true

php artisan optimize || true

echo "Restart LSWS"

systemctl restart lsws || true

echo "DEPLOY DONE"
'''

        stdin, stdout, stderr = ssh.exec_command(
            deploy_script
        )

        for line in iter(
            stdout.readline,
            ""
        ):
            print(line.strip())

        code = stdout.channel.recv_exit_status()

        if code != 0:

            print(
                stderr.read().decode()
            )

        ssh.close()

        print("DEPLOY SUCCESS")

    except Exception as e:

        print(e)

        try:
            ssh.close()
        except:
            pass

        if os.path.exists(ZIP_LOCAL_PATH):
            try:
                os.remove(ZIP_LOCAL_PATH)
            except Exception as remove_error:
                print(f"Could not remove local zip on cleanup: {remove_error}")


if __name__ == "__main__":
    main()
