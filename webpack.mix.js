const mix = require('laravel-mix');

mix.js('resources/js/ckeditor.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .setPublicPath('public');
