# Assignment 2 — Online Student Registration Portal

Built with HTML, CSS, JavaScript, jQuery and PHP.

## Features
- Student personal and academic registration form
- JavaScript/jQuery client-side validation
- PHP server-side validation
- Formatted application summary after submission
- Print-friendly result page
- Responsive dark theme
- No database: submitted data is displayed and not stored

## Run on your Mac
PHP must be installed. In Terminal, check:

```bash
php -v
```

Open Terminal in this extracted project folder and run:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000`.

Do not double-click `index.php`: PHP requires a PHP-enabled server to process the form.

## Cloud hosting
This project needs a host that supports PHP. GitHub Pages and other static-only hosting services cannot execute `process.php`. Upload `index.php`, `process.php`, `css/` and `js/` to a PHP-compatible hosting account, then test the form on the public URL.

## Test before submission
- Try submitting empty fields.
- Test invalid email and mobile number.
- Submit valid sample information.
- Check the formatted summary and print button.
- Test on phone and desktop.

This is a classroom demo only. It does not save data to a database or provide an official admission confirmation.
