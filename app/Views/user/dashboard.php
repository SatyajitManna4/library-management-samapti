<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reader Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            margin: 0; 
            padding: 0; 
        }
        .container { 
            max-width: 900px; 
            margin: 50px auto; 
            background-color: #fff; 
            padding: 25px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            border-radius: 6px; 
        }
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }
        h1 { 
            margin: 0; 
            color: #333; 
            font-size: 24px; 
        }
        .btn { 
            display: inline-block; 
            padding: 10px 18px; 
            color: #fff; 
            text-decoration: none; 
            border-radius: 4px; 
            font-weight: bold; 
        }
        .btn-green { 
            background-color: #28a745; 
        }
        .btn-green:hover { 
            background-color: #218838; 
        }
        .btn-red { 
            background-color: #dc3545; 
        }
        .btn-red:hover { 
            background-color: #c82333; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            padding: 12px; 
            border: 1px solid #ddd; 
            text-align: left; 
        }
        th { 
            background-color: #f8f9fa; 
        }
        .badge { 
            padding: 4px 8px; 
            border-radius: 4px; 
            color: #fff; 
            font-size: 12px; 
            text-transform: uppercase; 
        }
        .pending { 
            background-color: #ffc107; 
            color: #000; 
        }
        .approved { 
            background-color: #28a745; 
        }
        .rejected { 
            background-color: #dc3545; 
        }
        .rejection-note {
            color: #dc3545;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Welcome to the Reader Dashboard</h1>
            <a href="<?= base_url('logout') ?>" class="btn btn-red">Logout</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <p style="color: green; font-weight: bold;"><?= esc(session()->getFlashdata('success')) ?></p>
        <?php endif; ?>

        <div style="margin: 20px 0;">
            <a href="<?= base_url('user/reader_view') ?>" class="btn btn-green">+ Submit a Book Request</a>
        </div>

        <h2>My Book Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Librarian Note</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($requests)): ?>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= esc($req['book_title']) ?></td>
                            <td><?= esc($req['author']) ?></td>
                            <td><?= esc($req['description']) ?></td>
                            <td><span class="badge <?= esc($req['status']) ?>"><?= esc($req['status']) ?></span></td>
                            <td>
                                <?php if ($req['status'] === 'rejected'): ?>
                                    <span class="rejection-note"><strong>Why:</strong> <?= esc($req['rejection_reason'] ?? 'No reason provided') ?></span>
                                <?php elseif ($req['status'] === 'approved'): ?>
                                    <span style="color: #28a745; font-size: 13px;">Ready / Approved</span>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-size: 13px;">Awaiting review</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">No book requests submitted yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
