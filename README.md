## Author: Faruzan Halimi

## Assignment 2: Custom WordPress Theme

## The Metro Report
This project is a fully custom WordPress theme created for a news site "The Metro Report". I built this theme from scratch using LocalWP, VS Code, and dresearch on professional editorial layout and design practices.

### WordPress Theme Structure & Architecture

A WordPress theme controls how content is displayed on a website without changing the content itself. My  theme uses core template files such as `header.php`, `footer.php`, `index.php`, `single.php`, `page.php`. These work together using the WordPress template hierarchy. For example, thee `functions.php` file is used to enable theme features and navigation menus, while `style.css` contains the theme metadata and all custom styling.

### The Loop & Template Tags

The Loop is how WordPress displays posts from the database. It uses `have_posts()` to check if posts are available and `the_post()` to prepare each post’s data. Template tags such as `the_title()`, `the_content()`, `the_excerpt()`, and `get_permalink()` are used to output dynamic post information. This allows my theme to automatically display content created in the WordPress admin.