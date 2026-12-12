# PHP File Handling Lab

Nine PHP examples: writing a text file, reading lines, renaming a file, an append-only guestbook, safe image upload, CSV reading, archiving `.log` files, a locked counter, and safe file deletion (`delete.php?file=...`).

## Run

- PHP 8.0+ is required (`str_contains()` and `str_starts_with()` are used).
- Place the folder in your web server root, such as `C:\xampp\htdocs\php-file-handling`.
- Start Apache and open `http://localhost/php-file-handling/`.
- Allow PHP/Apache to write to the project folder for the file-writing exercises and to `uploads/`.

Task 3 renames the provided `config.txt` to `config.bak`; copy it back to rerun that demo. Task 5 accepts actual JPG/PNG image files only, checks their detected MIME type and a 2 MB limit, uses random filenames, and blocks script execution in `uploads/`. Task 9 rejects path traversal and resolves the target path before deletion.
