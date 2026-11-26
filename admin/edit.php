<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$id = $_GET['id'] ?? null;
$post = [
    'title' => '', 'slug' => '', 'excerpt' => '', 'content' => '', 'image' => '', 'published' => 0,
    'title_en' => '', 'excerpt_en' => '', 'content_en' => '',
];

if ($id) {
    $stmt = getDB()->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $post = array_merge($post, $found);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? '';
    $image = trim($_POST['image'] ?? '');
    $published = isset($_POST['published']) ? 1 : 0;

    $titleEn = trim($_POST['title_en'] ?? '');
    $excerptEn = trim($_POST['excerpt_en'] ?? '');
    $contentEn = $_POST['content_en'] ?? '';

    if ($id) {
        $stmt = getDB()->prepare('UPDATE blog_posts SET title=?, excerpt=?, content=?, image=?, published=?, title_en=?, excerpt_en=?, content_en=? WHERE id=?');
        $stmt->execute([$title, $excerpt, $content, $image, $published, $titleEn, $excerptEn, $contentEn, $id]);
    } else {
        $slug = slugify($title);
        $stmt = getDB()->prepare('INSERT INTO blog_posts (title, slug, excerpt, content, image, published, title_en, excerpt_en, content_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$title, $slug, $excerpt, $content, $image, $published, $titleEn, $excerptEn, $contentEn]);
    }
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $id ? 'სტატიის რედაქტირება' : 'ახალი სტატია' ?></title>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        body { background:#070b12; color:#e2e8f0; font-family:sans-serif; max-width:800px; margin:0 auto; padding:2rem 1rem; }
        label { display:block; margin-top:1rem; margin-bottom:.3rem; font-size:.875rem; color:#94a3b8; }
        input[type=text] { width:100%; padding:.75rem; border-radius:.5rem; border:1px solid #334155; background:#1e293b; color:#fff; box-sizing:border-box; font-family:inherit; }
        button { margin-top:1.5rem; padding:.75rem 1.5rem; border-radius:.5rem; border:none; background:#06b6d4; color:#0f172a; font-weight:bold; cursor:pointer; }
        a { color:#64748b; text-decoration:none; font-size:.875rem; }
        .checkbox-row { display:flex; align-items:center; gap:.5rem; margin-top:1rem; }
        .checkbox-row input { width:auto; }

        #editor-container-ge, #editor-container-en { background:#1e293b; border-radius:0 0 .5rem .5rem; }
        .ql-toolbar { background:#0f172a; border-color:#334155 !important; border-radius:.5rem .5rem 0 0; }
        .ql-container { border-color:#334155 !important; min-height:350px; color:#fff; }
        .ql-editor { min-height:350px; }
        .ql-editor img { max-width:100%; }
        .ql-snow .ql-stroke { stroke:#94a3b8; }
        .ql-snow .ql-picker { color:#94a3b8; }
        .ql-snow .ql-fill { fill:#94a3b8; }

        .lang-section { margin-top:2.5rem; padding-top:1.5rem; border-top:1px dashed #334155; }
        .lang-section h3 { color:#06b6d4; font-size:1rem; margin:0 0 .25rem; }
        .lang-section .hint { color:#64748b; font-size:.8rem; margin:0 0 1rem; }
    </style>
</head>
<body>
    <a href="dashboard.php">&larr; უკან</a>
    <h2><?= $id ? 'სტატიის რედაქტირება' : 'ახალი სტატია' ?></h2>
    <form method="post" id="post-form">

        <label>სათაური (ქართული)</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($post['title']) ?>">

        <label>მოკლე აღწერა (excerpt, ქართული)</label>
        <input type="text" name="excerpt" value="<?= htmlspecialchars($post['excerpt']) ?>">

        <label>მთავარი სურათი (არასავალდებულო) — ჩანს სიაში და სტატიის თავში. თუ არ აირჩევ, ავტომატურად აიღება ტექსტში პირველი ჩასმული სურათი.</label>
        <div style="display:flex; gap:.5rem; align-items:center;">
            <input type="text" name="image" id="image-field" value="<?= htmlspecialchars($post['image']) ?>" placeholder="აირჩიეთ ფაილი ან ჩაწერეთ URL" style="flex:1;">
            <button type="button" id="image-upload-btn" style="margin:0; padding:.75rem 1rem; white-space:nowrap;">ატვირთვა</button>
        </div>
        <img id="image-preview" src="<?= htmlspecialchars($post['image']) ?>" style="<?= $post['image'] ? '' : 'display:none;' ?> max-width:240px; margin-top:.75rem; border-radius:.5rem; border:1px solid #334155;">

        <label>ტექსტი (ქართული) — ფოტოს ატვირთვისთვის გამოიყენეთ ზედა ზოლის 🖼 ღილაკი. ფოტოზე დაწკაპებისას გამოჩენილი ჩარჩოდან შეძლებთ ზომის და align-ის (მარცხნივ/ცენტრში/მარჯვნივ) შეცვლას.</label>
        <div id="editor-container-ge"></div>
        <textarea name="content" id="content-field-ge" style="display:none;"><?= htmlspecialchars($post['content']) ?></textarea>

        <div class="lang-section">
            <h3>ინგლისური ვერსია</h3>
            <p class="hint">არასავალდებულოა. თუ შეავსებ, საიტზე ენის გადართვისას (EN ღილაკი) ეს ვერსია გამოჩნდება მის მაგივრად. თუ ცარიელი დარჩება, ინგლისურ რეჟიმშიც ქართული ტექსტი ჩანს.</p>

            <label>სათაური (ინგლისური)</label>
            <input type="text" name="title_en" value="<?= htmlspecialchars($post['title_en']) ?>">

            <label>მოკლე აღწერა (excerpt, ინგლისური)</label>
            <input type="text" name="excerpt_en" value="<?= htmlspecialchars($post['excerpt_en']) ?>">

            <label>ტექსტი (ინგლისური)</label>
            <div id="editor-container-en"></div>
            <textarea name="content_en" id="content-field-en" style="display:none;"><?= htmlspecialchars($post['content_en']) ?></textarea>
        </div>

        <div class="checkbox-row">
            <input type="checkbox" name="published" id="published" <?= $post['published'] ? 'checked' : '' ?>>
            <label for="published" style="margin:0;">გამოქვეყნებულია</label>
        </div>

        <button type="submit">შენახვა</button>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0.0/image-resize.min.js"></script>
    <script>
        Quill.register('modules/imageResize', ImageResize.default);

        // ერთი და იგივე ასატვირთი ლოგიკა ორივე (ქართული/ინგლისური) რედაქტორისთვის,
        // განსხვავება მხოლოდ ის არის, თუ რომელ Quill-ინსტანსში ჩასვამს სურათს.
        function makeImageHandler(getQuill) {
            return function () {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.click();

                input.onchange = () => {
                    const file = input.files[0];
                    if (!file) return;
                    const formData = new FormData();
                    formData.append('image', file);

                    fetch('upload.php', { method: 'POST', body: formData })
                        .then(res => res.json())
                        .then(data => {
                            if (data.url) {
                                const quill = getQuill();
                                const range = quill.getSelection(true);
                                quill.insertEmbed(range.index, 'image', data.url);
                                quill.setSelection(range.index + 1);
                            } else {
                                alert('ატვირთვის შეცდომა: ' + (data.error || 'უცნობი'));
                            }
                        })
                        .catch(() => alert('ატვირთვის შეცდომა'));
                };
            };
        }

        function createEditor(containerId) {
            const quill = new Quill(containerId, {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: [
                            [{ header: [2, 3, false] }],
                            ['bold', 'italic', 'underline'],
                            [{ align: [] }],
                            ['link', 'image'],
                            ['clean']
                        ],
                        handlers: {
                            image: makeImageHandler(() => quill)
                        }
                    },
                    imageResize: {
                        modules: ['Resize', 'DisplaySize', 'Toolbar']
                    }
                }
            });
            return quill;
        }

        const quillGe = createEditor('#editor-container-ge');
        const quillEn = createEditor('#editor-container-en');

        // დაკარგულ HTML-ს ჩატვირთავს არსებული სტატიის რედაქტირებისას
        const existingContentGe = document.getElementById('content-field-ge').value;
        if (existingContentGe) {
            quillGe.root.innerHTML = existingContentGe;
        }
        const existingContentEn = document.getElementById('content-field-en').value;
        if (existingContentEn) {
            quillEn.root.innerHTML = existingContentEn;
        }

        document.getElementById('post-form').addEventListener('submit', function () {
            document.getElementById('content-field-ge').value = quillGe.root.innerHTML;
            document.getElementById('content-field-en').value = quillEn.root.innerHTML;
        });

        // მთავარი სურათის ატვირთვა
        const imageField = document.getElementById('image-field');
        const imagePreview = document.getElementById('image-preview');
        const imageUploadBtn = document.getElementById('image-upload-btn');

        imageUploadBtn.addEventListener('click', function () {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.click();

            input.onchange = () => {
                const file = input.files[0];
                if (!file) return;
                const formData = new FormData();
                formData.append('image', file);

                imageUploadBtn.textContent = 'იტვირთება...';
                imageUploadBtn.disabled = true;

                fetch('upload.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if (data.url) {
                            imageField.value = data.url;
                            imagePreview.src = data.url;
                            imagePreview.style.display = 'block';
                        } else {
                            alert('ატვირთვის შეცდომა: ' + (data.error || 'უცნობი'));
                        }
                    })
                    .catch(() => alert('ატვირთვის შეცდომა'))
                    .finally(() => {
                        imageUploadBtn.textContent = 'ატვირთვა';
                        imageUploadBtn.disabled = false;
                    });
            };
        });

        // URL-ის ხელით ჩაწერისასაც პრევიუ განახლდეს
        imageField.addEventListener('input', function () {
            if (imageField.value) {
                imagePreview.src = imageField.value;
                imagePreview.style.display = 'block';
            } else {
                imagePreview.style.display = 'none';
            }
        });
    </script>
</body>
</html>