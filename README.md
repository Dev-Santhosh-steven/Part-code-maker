# Part Code Maker

A Laravel tool for inventory and spare-parts teams. It keeps master data (categories, brands, capacities, suppliers, models and standard part names) and uses it to generate consistent part codes, so the same part is never coded two different ways.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)

## Features

- **Part code creator** — build a part code from the selected master data
- **Master data management** — separate screens for:
  - Categories
  - Brands
  - Capacities
  - Suppliers
  - Models
  - Variants
  - Descriptions
  - Part names and standard part names
- **Links** — connect descriptions to part codes

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP, Laravel, Eloquent ORM |
| Frontend | Blade templates, Vite |
| Database | MySQL |

## Project structure

```
app/Http/Controllers/PartCodeController.php   main controller
app/Models/          Brand, Capacity, Category, Description, ModelEntry,
                     Part, PartName, StandardPartName, Supplier
resources/views/     part_code_creator and one screen per master-data table
```

## Getting started

```bash
git clone https://github.com/Dev-Santhosh-steven/Part-code-maker.git
cd Part-code-maker
composer install
cp .env.example .env
php artisan key:generate
# set your database details in .env
php artisan migrate
php artisan serve
```

Open http://127.0.0.1:8000

## Author

**Santhosh** — [GitHub](https://github.com/Dev-Santhosh-steven)
