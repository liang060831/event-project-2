# Event Management System Database Explanation

This database is designed for an event management website built with PHP and MySQL.

It supports:

- Admin event management
- Event categories
- Upcoming event listings
- Past event portfolio listings
- Event gallery images
- Customer enquiries
- Website/company settings
- WhatsApp enquiry contact details

## Database Name

```sql
event_management
```

## Tables

### admins

Stores admin login accounts.

Admins can log in to the admin panel, manage events, manage categories, and update website content.

Important columns:

- `admin_id`: Unique admin ID
- `username`: Admin login username
- `password`: Admin password, ideally saved using `password_hash()`
- `full_name`: Admin full name
- `created_at`: Account creation date

### categories

Stores event categories such as wedding events, corporate events, concerts, and roadshows.

Important columns:

- `category_id`: Unique category ID
- `category_name`: Category display name
- `slug`: SEO-friendly URL value
- `created_at`: Category creation date

### events

Stores the main upcoming/current event information.

Important columns:

- `event_id`: Unique event ID
- `category_id`: Links the event to a category
- `title`: Event title
- `slug`: SEO-friendly event URL
- `short_description`: Preview text
- `full_description`: Full event details
- `event_date`: Event date
- `event_time`: Event time text
- `location`: Event location
- `price`: Event price text
- `cover_image`: Main event image
- `whatsapp_number`: WhatsApp contact number
- `status`: Active or inactive
- `featured`: Whether the event should be highlighted

### event_images

Stores multiple gallery images for each event.

This creates a one-to-many relationship:

```text
1 event -> many images
```

### past_events

Stores completed events for portfolio or showcase pages.

Useful for previous weddings, concerts, roadshows, and corporate events.

### past_event_images

Stores multiple gallery images for each past event.

This works like `event_images`, but for completed events.

### enquiries

Stores customer enquiries or leads.

Important columns:

- `enquiry_id`: Unique enquiry ID
- `event_id`: Optional event connection
- `customer_name`: Customer name
- `customer_phone`: Customer phone number
- `customer_email`: Customer email
- `message`: Customer message
- `created_at`: Enquiry date

### settings

Stores website and company information that can be managed without editing code.

Important columns:

- `company_name`
- `company_email`
- `company_phone`
- `company_address`
- `company_logo`
- `facebook_link`
- `instagram_link`
- `tiktok_link`
- `whatsapp_number`

## Relationship Overview

```text
categories
  -> events
      -> event_images
      -> enquiries

past_events
  -> past_event_images

settings
  -> website contact and social information

admins
  -> manage website content
```

## System Flow

Public user:

1. Opens the website.
2. Views events.
3. Opens an event detail page.
4. Clicks the WhatsApp contact button.

Admin:

1. Logs in.
2. Adds, edits, or deletes events.
3. Uploads event images.
4. Manages categories.
5. Updates website/company settings.

## Import Instructions

Import `event_management.sql` using phpMyAdmin or the MySQL command line.

Example:

```bash
mysql -u root -p < event_management.sql
```

After importing, update `db.php` to use this database name if you want the PHP project to connect to it:

```php
$dbname = 'event_management';
```
