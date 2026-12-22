# Digital Wedding Invitation (PHP)

A digital wedding card with a private RSVP, personal QR codes, and an admin panel.

## Features
- Islamic-styled invitation: Bismillah, greeting, Surah Ar-Rum 30:21, du'a for the newlyweds, countdown, date, venue, map and calendar links.
- Private access: the invitation opens only with the secret link (`index.php?key=...`).
- "I will attend" button → guest enters name and phone number → gets a personal ticket page with their own QR code.
- Scanning the QR opens `verify.php`, which shows the card, the guest's name and a **VERIFIED** status. The first scan also marks the guest as checked in.
- Admin panel: login, guest list with search, check-in toggle, delete, CSV export, share link, all wedding details editable, password change.
- SQLite database (PDO), so no database server is needed. Works with XAMPP (PHP 8.x).

## Access limits (Admin > Wedding settings)
- **Max viewers:** each new browser that opens the invitation counts as one viewer. When the limit is reached, the link stops admitting new people. Set 0 for no limit.
- **Max RSVPs:** when this many people have registered, the link expires for everyone. Set 0 for no limit.
- **Link expires at:** optional date and time after which the link stops working.
- **Generate new link** invalidates the old link, and resets the viewer count.
- Guests who have already registered keep their personal ticket link, even after the invitation link closes.
- A viewer counts per browser, not per person. Clearing cookies counts as a new viewer. For a strict guest list, use a limit that matches your invitations.

## Attendance and QR pass
- RSVP asks for name, phone number and address.
- After the invitation text, the guest downloads a PNG entry pass with their QR code.
- Attendance shows as **Confirmed** only after the pass is downloaded. The admin list shows Pending or Confirmed.
- Scanning the QR shows **Verified** only for confirmed guests.

## Languages
- English and Amharic (አማርኛ). Guests switch with the button in the top-right corner, and the choice is remembered.
- Couple names, message, venue and other text have Amharic fields in Admin > Wedding settings. An empty Amharic field falls back to English.
- The Amharic wording was written without a native review. Please check it before you send the invitation.

## Setup (XAMPP on Windows)
1. Copy this folder to `C:\xampp\htdocs\wedding`.
2. Start **Apache** in the XAMPP Control Panel. (MySQL is not needed.)
3. Edit `config.php`: set `APP_TIMEZONE` and change `ADMIN_DEFAULT_PASSWORD` **before the first visit**.
4. Open `http://localhost/wedding/admin/login.php`, log in with the default username and password, and go to **Change password** straight away.
5. Go to **Wedding settings** and fill in the names, date, venue and message.
6. On the **Guests** page, click **Copy link** and send that private link to your guests.

The database file is created automatically at `data/wedding.sqlite`. Back it up to keep your guest list.

## Going online
- Upload the folder to any PHP 8.x host with SQLite (PDO) enabled.
- Use HTTPS. The QR codes and the admin login should not run over plain HTTP.
- The `data/` folder is blocked by `.htaccess`. Keep it that way.

## Notes
- QR codes are drawn in the browser with the qrcodejs library from cdnjs. The QR contains the link to `verify.php?t=<token>`. The token is random and unguessable.
- Fonts come from Google Fonts. Arabic text uses the Amiri font.
- To change the design colours, edit the `:root` variables in `assets/css/style.css`.
- To rotate the invitation link, use **Generate new link** in settings. Old links stop working immediately.
