# WordPress Custom Paint Calculator

A popup paint calculator for an ecommerce website built with WordPress and WP Bakery. It estimates how much paint is needed based on square metres.

## Demo

https://github.com/user-attachments/assets/c4f1c25c-da44-4ea0-912e-c0a19a00bdab

## Features

* Select Wall, Room, Ceiling or Trimmings
* Enter length, height and width in metres
* Select number of doors (800 x 2000 mm) and windows
* Shows area in m² and litres of paint (9 m² per litre)
* Opens as a popup

## Files

* `functions_paint_calculator.php`: shortcode, popup HTML and CSS (added to the theme `functions.php`)
* `footer_paint_calculator.php`: shortcode call and calculator JavaScript (added to the theme `footer.php`)

## Setup

1. Add the code from `functions_paint_calculator.php` to your child theme `functions.php` (skip the opening PHP tag).
2. Add the code from `footer_paint_calculator.php` to `footer.php`, before the closing body tag.
3. Add a button or link pointing to `#paintcalculator` to open the popup.

## Author

Muhammad Afaq
