# PHP Time Converter

A lightweight, standalone PHP tool for converting time between 24-hour,
12-hour and Military Time formats. It supports multiple time inputs,
alternative time separators, AM/PM indicators and Military Time zone
letters.

## Features

-   Convert one or several times in a single operation.
-   Choose the 24-hour format, the 12-hour format, Military Time, or
    display all three results.
-   Recognise 12-hour inputs with `AM`, `PM`, `a.m.` or `p.m.`.
-   Accept alternative separators: colon, full stop, comma, semicolon,
    hyphen or space.
-   Accept compact numeric input containing three or four digits (for
    example, `900` or `1430`).
-   Recognise Military Time zone letters and display their UTC offsets
    and zone names.
-   Run as a standalone PHP application, without a database or Composer
    dependencies.

## Requirements

-   A web server with PHP support.
-   A modern web browser with JavaScript enabled.
-   An internet connection in the browser to load jQuery 3.6.0 from the
    jQuery CDN.

## Installation

1.  Download or clone this repository.
2.  Upload `index.php` and `convert.php` to the same directory on a
    PHP-enabled web server.
3.  Open `index.php` in your browser.

No database setup, Composer installation or build process is required.

## Usage

1.  Enter a time in the first input field.
2.  Use the "+" button to add further time fields, if needed.
3.  Select the output format: "24 hours", "12 hours", "Military
    Time", or "All".
4.  Select "Convert" to display the result or results.
5.  Select "Reset" to clear the inputs and results and restore the
    default format.

## Accepted input formats

  Input         Meaning
  ------------- -----------------------------------------
  `14:30`       24-hour time
  `9:05`        24-hour time
  `2:30 PM`     12-hour time
  `2:30 p.m.`   12-hour time with dotted AM/PM notation
  `14.30`       24-hour time using a full stop
  `14-30`       24-hour time using a hyphen
  `900`         09:00
  `1430`        14:30
  `1430B`       14:30 with the Bravo time-zone letter

Compact numeric input must contain at least three digits. One- and
two-digit inputs are rejected to avoid ambiguous interpretations. Hours
and minutes must form a valid time in the range `00:00` to `23:59`.

A final Military Time zone letter can be appended to a time. Recognised
letters are `A`--`I`, `K`--`M`, `N`--`Y` and `Z`; the letter `J` is not
used. When a recognised letter is supplied, the 24-hour and 12-hour
results include its UTC offset and zone name, while the Military Time
result retains the letter.

## Example

For the input `1430B`, the converter returns:

-   24-hour format: `14:30 UTC+02:00 (Bravo Time Zone)`
-   12-hour format: `2:30 PM UTC+02:00 (Bravo Time Zone)`
-   Military Time: `1430B`

## Project files

-   `index.php` --- user interface and browser-side interaction.
-   `convert.php` --- input validation and time conversion.

## Author

Created by Eugi Gufo.

Website: <https://eugigufo.net/en/>

## Licence

This project is licensed under the GNU General Public License, version
2 or (at your option) any later version. See the `LICENSE` file for
the complete licence text.

jQuery is loaded externally from its CDN and is not included in this
repository. It remains subject to its own licence.
