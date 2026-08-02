<?php
require_once __DIR__ . '/../includes/storage.php';

sdma_require_admin();
$admin = sdma_current_admin();
$newsItems = sdma_news_items();
$galleryItems = sdma_gallery_items();
$jobItems = sdma_job_items();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'save_news') {
        $title = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $existing = $id > 0 ? sdma_find_item_by_id($newsItems, $id) : null;

        if ($title === '' || $summary === '' || $content === '') {
            sdma_set_flash('danger', 'Please complete all news fields.');
        } else {
            $newsRecord = [
                'id' => $existing['id'] ?? sdma_next_item_id($newsItems),
                'title' => $title,
                'summary' => $summary,
                'content' => $content,
                'image' => $existing['image'] ?? null,
                'created_at' => $existing['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'author' => $existing['author'] ?? ($admin['display_name'] ?? 'Admin'),
            ];

            if ($existing) {
                $newsItems = sdma_replace_item_by_id($newsItems, $id, $newsRecord);
                sdma_set_flash('success', 'News item updated successfully.');
            } else {
                $newsItems[] = $newsRecord;
                sdma_set_flash('success', 'News item published successfully.');
            }

            sdma_save_news_items($newsItems);
        }
    }

    if ($action === 'delete_news') {
        $newsItems = sdma_delete_item_by_id($newsItems, $id);
        sdma_save_news_items($newsItems);
        sdma_set_flash('success', 'News item removed.');
    }

    if ($action === 'save_gallery') {
        $title = trim($_POST['title'] ?? '');
        $caption = trim($_POST['caption'] ?? '');
        $existing = $id > 0 ? sdma_find_item_by_id($galleryItems, $id) : null;
        $hasUpload = !empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name']);
        $upload = null;

        if ($title === '' || $caption === '') {
            sdma_set_flash('danger', 'Please complete all gallery fields.');
        } else {
            if ($hasUpload) {
                $upload = sdma_store_upload('image', 'gallery');
                if (!$upload['ok']) {
                    sdma_set_flash('danger', $upload['message']);
                    header('Location: index.php?edit_type=gallery&edit_id=' . $id);
                    exit;
                }
            }

            $galleryRecord = [
                'id' => $existing['id'] ?? sdma_next_item_id($galleryItems),
                'title' => $title,
                'caption' => $caption,
                'image' => $hasUpload ? ($upload['path'] ?? null) : ($existing['image'] ?? null),
                'created_at' => $existing['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'author' => $existing['author'] ?? ($admin['display_name'] ?? 'Admin'),
            ];

            if ($existing) {
                $galleryItems = sdma_replace_item_by_id($galleryItems, $id, $galleryRecord);
                sdma_set_flash('success', 'Gallery image updated successfully.');
            } else {
                $galleryItems[] = $galleryRecord;
                sdma_set_flash('success', 'Gallery image uploaded successfully.');
            }

            sdma_save_gallery_items($galleryItems);
        }
    }

    if ($action === 'delete_gallery') {
        $galleryItems = sdma_delete_item_by_id($galleryItems, $id);
        sdma_save_gallery_items($galleryItems);
        sdma_set_flash('success', 'Gallery image removed.');
    }

    if ($action === 'save_job') {
        $title = trim($_POST['title'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status = trim($_POST['status'] ?? 'open');
        $existing = $id > 0 ? sdma_find_item_by_id($jobItems, $id) : null;

        if ($title === '' || $department === '' || $location === '' || $description === '') {
            sdma_set_flash('danger', 'Please complete all job vacancy fields.');
        } else {
            $jobRecord = [
                'id' => $existing['id'] ?? sdma_next_item_id($jobItems),
                'title' => $title,
                'department' => $department,
                'location' => $location,
                'deadline' => $deadline,
                'description' => $description,
                'status' => $status === 'closed' ? 'closed' : 'open',
                'created_at' => $existing['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'author' => $existing['author'] ?? ($admin['display_name'] ?? 'Admin'),
            ];

            if ($existing) {
                $jobItems = sdma_replace_item_by_id($jobItems, $id, $jobRecord);
                sdma_set_flash('success', 'Job vacancy updated successfully.');
            } else {
                $jobItems[] = $jobRecord;
                sdma_set_flash('success', 'Job vacancy published successfully.');
            }

            sdma_save_job_items($jobItems);
        }
    }

    if ($action === 'delete_job') {
        $jobItems = sdma_delete_item_by_id($jobItems, $id);
        sdma_save_job_items($jobItems);
        sdma_set_flash('success', 'Job vacancy removed.');
    }

    header('Location: index.php');
    exit;
}

$flash = sdma_pull_flash();
$editType = $_GET['edit_type'] ?? '';
$editId = (int) ($_GET['edit_id'] ?? 0);
$editNews = $editType === 'news' ? sdma_find_item_by_id($newsItems, $editId) : null;
$editGallery = $editType === 'gallery' ? sdma_find_item_by_id($galleryItems, $editId) : null;
$editJob = $editType === 'job' ? sdma_find_item_by_id($jobItems, $editId) : null;

function sdma_excerpt(string $text, int $limit = 120): string
{
    if (mb_strlen($text) <= $limit) {
        return $text;
    }

    return mb_substr($text, 0, $limit - 3) . '...';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | Sarah Doe Memorial Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: #f4f7fb;
            font-family: 'Poppins', sans-serif;
        }
        .dashboard-hero {
            background: linear-gradient(135deg, #0b1e3f 0%, #14386d 100%);
            color: #fff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 20px 45px rgba(11, 30, 63, 0.15);
        }
        .stat-tile {
            background: #fff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            height: 100%;
        }
        .panel-card {
            background: #fff;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }
        .section-label {
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 0.78rem;
            color: #6c757d;
            font-weight: 700;
        }
        .content-preview img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 16px;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .form-hint {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container py-4 py-lg-5">
        <div class="dashboard-hero mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                <div>
                    <span class="badge bg-light text-dark mb-3">Admin Dashboard</span>
                    <h1 class="display-6 fw-bold mb-2">Content Manager</h1>
                    <p class="mb-0">Post news, gallery images, and job vacancies from one secure place.</p>
                </div>
                <div class="text-lg-end">
                    <p class="mb-1">Signed in as</p>
                    <h5 class="mb-3"><?php echo htmlspecialchars($admin['display_name'] ?? 'Admin'); ?></h5>
                    <a href="logout.php" class="btn btn-outline-light">Log Out</a>
                </div>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-tile">
                    <div class="section-label">News</div>
                    <h2 class="mb-0"><?php echo count($newsItems); ?></h2>
                    <p class="text-muted mb-0">Published items</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-tile">
                    <div class="section-label">Gallery</div>
                    <h2 class="mb-0"><?php echo count($galleryItems); ?></h2>
                    <p class="text-muted mb-0">Uploaded images</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-tile">
                    <div class="section-label">Jobs</div>
                    <h2 class="mb-0"><?php echo count($jobItems); ?></h2>
                    <p class="text-muted mb-0">Vacancy posts</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card panel-card h-100">
                    <div class="card-body">
                        <div class="section-label mb-2">News</div>
                        <h3 class="h4 mb-3"><?php echo $editNews ? 'Edit News Item' : 'Post School News'; ?></h3>
                        <?php if ($editNews): ?>
                            <div class="alert alert-info py-2">Editing: <?php echo htmlspecialchars($editNews['title']); ?></div>
                            <a class="btn btn-sm btn-outline-secondary mb-3" href="index.php#news-form">Cancel edit</a>
                        <?php endif; ?>
                        <form method="post" class="row g-3" id="news-form">
                            <input type="hidden" name="action" value="save_news">
                            <input type="hidden" name="id" value="<?php echo (int) ($editNews['id'] ?? 0); ?>">
                            <div class="col-12">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($editNews['title'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Summary</label>
                                <input type="text" name="summary" class="form-control" value="<?php echo htmlspecialchars($editNews['summary'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Content</label>
                                <textarea name="content" rows="5" class="form-control" required><?php echo htmlspecialchars($editNews['content'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-gold"><?php echo $editNews ? 'Update News' : 'Publish News'; ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card panel-card h-100">
                    <div class="card-body">
                        <div class="section-label mb-2">Gallery</div>
                        <h3 class="h4 mb-3"><?php echo $editGallery ? 'Edit Gallery Image' : 'Upload Gallery Image'; ?></h3>
                        <?php if ($editGallery): ?>
                            <div class="alert alert-info py-2">Editing: <?php echo htmlspecialchars($editGallery['title']); ?></div>
                            <a class="btn btn-sm btn-outline-secondary mb-3" href="index.php#gallery-form">Cancel edit</a>
                        <?php endif; ?>
                        <form method="post" enctype="multipart/form-data" class="row g-3" id="gallery-form">
                            <input type="hidden" name="action" value="save_gallery">
                            <input type="hidden" name="id" value="<?php echo (int) ($editGallery['id'] ?? 0); ?>">
                            <div class="col-12">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($editGallery['title'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Caption</label>
                                <input type="text" name="caption" class="form-control" value="<?php echo htmlspecialchars($editGallery['caption'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Image <?php echo $editGallery ? '(leave blank to keep current image)' : ''; ?></label>
                                <input type="file" name="image" class="form-control" accept="image/*" <?php echo $editGallery ? '' : 'required'; ?>>
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-gold"><?php echo $editGallery ? 'Update Image' : 'Upload Image'; ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card panel-card h-100">
                    <div class="card-body">
                        <div class="section-label mb-2">Jobs</div>
                        <h3 class="h4 mb-3"><?php echo $editJob ? 'Edit Job Vacancy' : 'Post Job Vacancy'; ?></h3>
                        <?php if ($editJob): ?>
                            <div class="alert alert-info py-2">Editing: <?php echo htmlspecialchars($editJob['title']); ?></div>
                            <a class="btn btn-sm btn-outline-secondary mb-3" href="index.php#job-form">Cancel edit</a>
                        <?php endif; ?>
                        <form method="post" class="row g-3" id="job-form">
                            <input type="hidden" name="action" value="save_job">
                            <input type="hidden" name="id" value="<?php echo (int) ($editJob['id'] ?? 0); ?>">
                            <div class="col-12">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($editJob['title'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control" value="<?php echo htmlspecialchars($editJob['department'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($editJob['location'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Deadline</label>
                                <input type="text" name="deadline" class="form-control" value="<?php echo htmlspecialchars($editJob['deadline'] ?? ''); ?>" placeholder="Aug 30, 2026">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="open" <?php echo (($editJob['status'] ?? 'open') === 'open') ? 'selected' : ''; ?>>Open</option>
                                    <option value="closed" <?php echo (($editJob['status'] ?? 'open') === 'closed') ? 'selected' : ''; ?>>Closed</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="4" class="form-control" required><?php echo htmlspecialchars($editJob['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-gold"><?php echo $editJob ? 'Update Vacancy' : 'Publish Vacancy'; ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-4">
                <div class="card panel-card h-100">
                    <div class="card-body">
                        <div class="section-label mb-2">Recent News</div>
                        <div class="d-grid gap-3">
                            <?php foreach ($newsItems as $item): ?>
                                <div class="border rounded-4 p-3">
                                    <div class="d-flex justify-content-between gap-2 mb-2">
                                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                        <div class="d-flex gap-2">
                                            <a href="index.php?edit_type=news&edit_id=<?php echo (int) $item['id']; ?>#news-form" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="post" onsubmit="return confirm('Delete this news item?');">
                                                <input type="hidden" name="action" value="delete_news">
                                                <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                    <p class="mb-2 text-muted"><?php echo htmlspecialchars(sdma_excerpt($item['summary'] ?? '')); ?></p>
                                    <small class="text-muted"><?php echo htmlspecialchars($item['created_at'] ?? ''); ?></small>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$newsItems): ?>
                                <p class="text-muted mb-0">No news posted yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card panel-card h-100">
                    <div class="card-body">
                        <div class="section-label mb-2">Recent Gallery Uploads</div>
                        <div class="row g-3 content-preview">
                            <?php foreach ($galleryItems as $item): ?>
                                <div class="col-12">
                                    <div class="border rounded-4 p-3">
                                        <div class="d-flex justify-content-between gap-2 mb-2">
                                            <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                            <div class="d-flex gap-2">
                                                <a href="index.php?edit_type=gallery&edit_id=<?php echo (int) $item['id']; ?>#gallery-form" class="btn btn-sm btn-outline-primary">Edit</a>
                                                <form method="post" onsubmit="return confirm('Delete this gallery image?');">
                                                    <input type="hidden" name="action" value="delete_gallery">
                                                    <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="../<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="mb-2">
                                        <?php endif; ?>
                                        <p class="mb-1"><?php echo htmlspecialchars($item['caption'] ?? ''); ?></p>
                                        <small class="text-muted"><?php echo htmlspecialchars($item['created_at'] ?? ''); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$galleryItems): ?>
                                <p class="text-muted mb-0">No gallery images uploaded yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card panel-card h-100">
                    <div class="card-body">
                        <div class="section-label mb-2">Job Vacancies</div>
                        <div class="d-grid gap-3">
                            <?php foreach ($jobItems as $item): ?>
                                <div class="border rounded-4 p-3">
                                    <div class="d-flex justify-content-between gap-2 mb-2">
                                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                        <div class="d-flex gap-2">
                                            <a href="index.php?edit_type=job&edit_id=<?php echo (int) $item['id']; ?>#job-form" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="post" onsubmit="return confirm('Delete this vacancy?');">
                                                <input type="hidden" name="action" value="delete_job">
                                                <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                    <p class="mb-1"><span class="fw-semibold">Department:</span> <?php echo htmlspecialchars($item['department']); ?></p>
                                    <p class="mb-1"><span class="fw-semibold">Location:</span> <?php echo htmlspecialchars($item['location']); ?></p>
                                    <p class="mb-1"><span class="fw-semibold">Deadline:</span> <?php echo htmlspecialchars($item['deadline'] ?: 'Not set'); ?></p>
                                    <p class="mb-2 text-muted"><?php echo htmlspecialchars(sdma_excerpt($item['description'] ?? '')); ?></p>
                                    <span class="badge bg-<?php echo ($item['status'] ?? 'open') === 'open' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars(ucfirst($item['status'] ?? 'open')); ?></span>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$jobItems): ?>
                                <p class="text-muted mb-0">No job vacancies posted yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
