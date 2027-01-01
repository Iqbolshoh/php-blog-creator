# ✍️ PHP Blog Creator

A small, good-looking **blog with its own admin panel**, written in **plain PHP**. 📰 Visitors see a grid of post cards on the home page. The admin signs in (username, password and a 5-character code), then **creates, edits and deletes posts** with an image upload and a live preview. 🖼️

There is **no database**: every post is stored in one JSON file (`data/blogs.json`) and images go to `uploads/`. No Composer, no npm, no build step. Just run `php -S`. ⚡

<p align="left">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4.svg?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8">
  <img src="https://img.shields.io/badge/HTML5-%23E34F26.svg?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-%231572B6.svg?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
  <img src="https://img.shields.io/badge/JavaScript-%23F7DF1C.svg?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/Storage-JSON%20file-4a3a2c.svg?style=for-the-badge" alt="JSON file storage">
  <img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="MIT License">
</p>

## 📚 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [💾 Data Format](#-data-format)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 📰 **Public blog page** with a responsive card grid: cover image, date, category badge, title, short description and a "read more" button.
- 🔐 **Admin login** protected by a username, a password and a 5-character code that changes after every wrong try.
- 📋 **Dashboard** with every post in a table: thumbnail, date, category, title, description and the button text, plus *Edit* and *Delete* actions.
- 📝 **Create posts** with an image upload (JPG, PNG or WEBP, up to 5 MB), alt text, date, category, title, description and a custom button label.
- 👀 **Live image preview** before saving, on both the create and the edit page.
- ✏️ **Edit posts**: keep the current image or upload a new one, and see a success message after saving.
- 🗑️ **Delete posts** after a confirmation prompt. The uploaded image is removed too.
- ⚠️ **Clear validation messages** in a toast for every missing field.
- 🛡️ **Safe by default**: uploads are checked to be real JPG/PNG/WEBP images and get random names, every admin form has a CSRF token, and all post text is HTML-escaped.
- 🏷️ **Seven categories**: travel, food, technology, books, sports, health and business.
- 📱 **Mobile friendly** pages, from 390 px phones up to wide desktops.
- 💾 **No database needed**: posts live in `data/blogs.json`.

> 🇺🇿 The interface text is in Uzbek; the code and this README are in English.

## 📸 Screenshots

### 🌐 Public blog

| Desktop | Mobile (390 px) |
| :---: | :---: |
| <img src="screenshots/home-desktop.webp" alt="Blog home page on desktop" width="600"> | <img src="screenshots/home-mobile-1.webp" alt="Blog home page on mobile, part 1" width="220"> |

<details>
<summary>📱 More of the mobile home page</summary>

| Part 2 | Part 3 |
| :---: | :---: |
| <img src="screenshots/home-mobile-2.webp" alt="Blog home page on mobile, part 2" width="220"> | <img src="screenshots/home-mobile-3.webp" alt="Blog home page on mobile, part 3" width="220"> |

</details>

### 🔐 Admin login

| Login | Wrong code | Mobile |
| :---: | :---: | :---: |
| <img src="screenshots/login.webp" alt="Admin login" width="360"> | <img src="screenshots/login-error.webp" alt="Login with an error toast" width="360"> | <img src="screenshots/login-mobile.webp" alt="Admin login on mobile" width="180"> |

### 📋 Dashboard

| Desktop | Mobile |
| :---: | :---: |
| <img src="screenshots/admin-dashboard.webp" alt="Admin dashboard with all posts" width="600"> | <img src="screenshots/admin-mobile.webp" alt="Admin dashboard on mobile" width="220"> |

### 📝 Create and edit posts

| New post | Validation error | Filled form with preview |
| :---: | :---: | :---: |
| <img src="screenshots/create-form.webp" alt="Create post form" width="300"> | <img src="screenshots/create-error.webp" alt="Create form with a validation error" width="300"> | <img src="screenshots/create-filled.webp" alt="Create form with image preview" width="300"> |

| Edit post | Saved | Create on mobile |
| :---: | :---: | :---: |
| <img src="screenshots/edit-form.webp" alt="Edit post form" width="300"> | <img src="screenshots/edit-success.webp" alt="Edit form after a successful save" width="300"> | <img src="screenshots/create-mobile.webp" alt="Create form on mobile" width="180"> |

## 🧭 How to Use

1. 🌐 Open the home page to see every post.
2. 🔐 Go to `/admin/` and sign in with the default account:

   | Username | Password |
   | --- | --- |
   | `admin` | `12345678` |

   Type the 5-character code shown next to the code field.
3. ➕ Click **Yangi blog yaratiş** (new post), pick an image, fill in every field and save.
4. ✏️ Use **Tahrirlaş** (edit) to change a post, or **Öçiriş** (delete) to remove it.
5. 🚪 **Çiqiş** logs you out.

> 🔒 Change the default username and password in `admin/login.php` before you put the site online.

## 🚀 Getting Started

**Requirements:** PHP 8.0 or newer with the `fileinfo` extension (it is on by default). Nothing else.

```bash
git clone https://github.com/Iqbolshoh/php-blog-creator.git
cd php-blog-creator
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000> for the blog and <http://127.0.0.1:8000/admin/> for the admin panel.

On Apache or Nginx, put the folder in your web root. The web server user must be able to write to `data/blogs.json` and `uploads/`:

```bash
chmod 664 data/blogs.json
chmod 775 uploads
```

## 🗂 Structure

```
php-blog-creator/
├── index.php            # 📰 public blog page (card grid)
├── components/
│   ├── header.php       # site header with the logo
│   └── footer.php       # site footer with social icons
├── admin/
│   ├── login.php        # 🔐 sign-in form with the 5-character code
│   ├── index.php        # 📋 dashboard table of all posts
│   ├── create.php       # 📝 new post form + image upload
│   ├── edit.php         # ✏️ edit form, optional new image
│   ├── delete.php       # 🗑️ deletes a post and its image (POST only)
│   ├── logout.php       # 🚪 ends the session
│   └── helpers.php      # 🧰 login guard, CSRF tokens, JSON storage, safe image upload
├── assets/
│   ├── style.css        # public blog styles
│   ├── admin.css        # dashboard styles
│   ├── create-edit.css  # create/edit form styles
│   └── login.css        # login page styles
├── data/
│   └── blogs.json       # 💾 all posts
├── uploads/             # 🖼️ uploaded cover images
└── screenshots/         # README images
```

## 💾 Data Format

Each post in `data/blogs.json` looks like this:

```json
{
  "id": 1,
  "image": "uploads/1781848978_1.jpg",
  "alt": "Mountain view",
  "date": "19-iyun, 2026",
  "category": "Sayohat",
  "title": "Post title",
  "description": "A short summary shown on the card.",
  "readMoreText": "Batafsil"
}
```

`image` can be a path inside `uploads/` or a full `https://` URL.

## 🛠 Tech Stack

- 🐘 **PHP 8**: sessions, file uploads, JSON read/write
- 🧱 **HTML5 + CSS3**: hand-written styles, CSS grid and flexbox
- ⚡ **Vanilla JavaScript**: image preview with `FileReader`
- 🎨 **Font Awesome 6** icons from a CDN

## 🤝 Contributing

Ideas and pull requests are welcome! 🙌 Some good next steps:

- 📖 a single-post page for the "read more" button
- 🔎 search and category filters on the home page
- 🔑 hashed admin passwords stored outside the code
- 📄 pagination for long post lists

1. Fork the repo
2. Create a branch: `git checkout -b feature/my-idea`
3. Commit your changes: `git commit -m "feat: add my idea"`
4. Push and open a pull request

## 📄 License

This project is released under the [MIT License](LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
