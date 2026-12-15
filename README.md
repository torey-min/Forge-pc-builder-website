# FORGE PC Builder: Assignment

This repository holds the Dynamic Web Development assignment. It has two folders:

| Folder | What it is |
|---|---|
| [`Forge_PC_Builder/`](Forge_PC_Builder/) | The website itself (PHP, JavaScript, CSS). It has its own [README](Forge_PC_Builder/README.md). |
| [`database-setup/`](database-setup/) | Two scripts that create the `pc_builder` database and fill it with components. |
| [`docs/`](docs/) | The two hand-drawn maps used below. |

## Setting up

1. Put the `Assignment` folder inside the WAMP `www` folder and start WAMP (Apache and MySQL).
2. Open `database-setup/pc_builder_create_database.php` in the browser. It creates the `pc_builder` database and its 10 tables. It uses `IF NOT EXISTS`, so running it again does not delete data.
3. Open `database-setup/pc_builder_populate_data.php` to add the components.
4. Open `Forge_PC_Builder/index.php`, for example `http://localhost/MinProject/Project/Assignment/Forge_PC_Builder/`.

The database connection details are in `Forge_PC_Builder/db_connect.php` and at the top of both setup scripts.

## How the pages connect

![Hand-drawn map of how the pages link to each other](docs/page-map.jpg)

The header (`header.php`) is on every full page, so its links reach Home, Builder, My Builds and Log out from anywhere. Solid arrows are links the user clicks. Dashed arrows are redirects done by PHP with `header('Location: ...')`.

| From | To | How | Line |
|---|---|---|---|
| `header.php` | `index.php`, `builder.php`, `my_builds.php` | Navigation links | 20, 21, 22 |
| `header.php` | `logout.php` | "Log out" link (only when logged in) | 28 |
| `index.php` | `builder.php` | "Start building" button | 13 |
| `index.php` | 7 category pages | Category tiles | 19, 28 |
| `builder.php` | 7 category pages | Category tiles | 18 |
| Category pages | `builder.php` | "Builder" link | `category_page.php` 33 |
| `builder.php` | `save_build.php` | Save form (from `get_build.php`) | `get_build.php` 48 |
| `save_build.php` | `builder.php` | Redirect if not logged in or build empty | 7, 11 |
| `save_build.php` | `my_builds.php` | Redirect after saving | 40 |
| `my_builds.php` | `builder.php` | "Start building" link | 49 |
| `logout.php` | `index.php` | Redirect after clearing the session | 8 |

The 7 category pages (`cpu.php`, `motherboard.php`, `gpu.php`, `ram.php`, `storage.php`, `psu.php`, `case.php`) are tiny files that set `$category` and then `include 'category_page.php'`, so one template draws all of them. `save_build.php` and `logout.php` show no HTML: they do their job and redirect.

## Which function calls which page

![Hand-drawn map of which page calls which JavaScript function and which PHP child page](docs/function-map.jpg)

Each row is: the page and button the user uses → the JavaScript function it calls → the child page that function fetches. `B.js` is `js/builder.js` and `U.js` is `js/utils.js`.

| Page and action | Function (line) | Fetches (line) | Child page returns |
|---|---|---|---|
| `category_page.php` filter form (39, 103) | `showComponents()` builder.js 7 | `show_components.php` (11) | HTML |
| `show_components.php` "Add to build" (121) | `addToBuild(id)` builder.js 48 | `add_to_build.php` (52) | JSON |
| `builder.php` page load (builder.js 144-146) | `updateBuild()` builder.js 73 | `get_build.php` (74) | HTML |
| `get_build.php` "Remove" in table (38) | `removeFromBuild(type)` builder.js 87 | `remove_from_build.php` (91) | Text, then calls `updateBuild()` |
| `my_builds.php` "Delete build" (66) | `deleteBuild(id)` builder.js 110 | `delete_build.php` (118) | JSON |
| `footer.php` login form (18) | `loginUser()` utils.js 35 | `login.php` (38) | JSON |
| `footer.php` register form (35) | `createUser()` utils.js 61 | `register.php` (64) | Text |
| `footer.php` theme select (55) | `setTheme(value)` utils.js 84 | `set_theme.php` (88) | Text (the theme name), after setting the cookie |

All file paths and line numbers are inside `Forge_PC_Builder/`. A child page is a PHP file that is never opened as a page. JavaScript fetches it in the background with `fetch()`, and only part of the current page changes, with no reload.
