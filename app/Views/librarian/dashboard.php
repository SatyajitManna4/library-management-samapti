<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            margin: 0; 
            padding: 0; 
        }
        .container { 
            max-width: 1050px; 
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
            padding: 6px 12px; 
            color: #fff; 
            text-decoration: none; 
            border: none;
            border-radius: 4px; 
            font-size: 13px; 
            font-weight: bold; 
            cursor: pointer;
        }
        .btn-approve { 
            background-color: #28a745; 
        }
        .btn-reject { 
            background-color: #dc3545; 
        }
        .btn-cancel {
            background-color: #6c757d;
        }
        .btn-logout { 
            background-color: #343a40; 
            padding: 10px 18px; 
            font-size: 14px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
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

        /* Reject Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-box {
            background: #fff;
            width: 100%;
            max-width: 440px;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .modal-box h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
        }
        .modal-box textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            margin-bottom: 15px;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Librarian Dashboard — Book Requests</h1>
            <a href="<?= base_url('logout') ?>" class="btn btn-logout">Logout</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <p style="color: green; font-weight: bold;"><?= esc(session()->getFlashdata('success')) ?></p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <p style="color: #dc3545; font-weight: bold;"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reader</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions / Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($requests)): ?>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= esc($req['id']) ?></td>
                            <td><?= esc($req['username'] ?? 'Unknown') ?></td>
                            <td><?= esc($req['book_title']) ?></td>
                            <td><?= esc($req['author']) ?></td>
                            <td><?= esc($req['description']) ?></td>
                            <td><span class="badge <?= esc($req['status']) ?>"><?= esc($req['status']) ?></span></td>
                            <td>
                                <?php if ($req['status'] === 'pending'): ?>
                                    <a href="<?= base_url('librarian/approve/' . $req['id']) ?>" class="btn btn-approve">Approve</a>
                                    <button type="button" class="btn btn-reject" onclick="openRejectModal(<?= esc($req['id']) ?>, '<?= esc($req['book_title'], 'js') ?>')">Reject</button>
                                <?php elseif ($req['status'] === 'rejected'): ?>
                                    <small style="color: #dc3545;"><strong>Why:</strong> <?= esc($req['rejection_reason'] ?? 'No reason provided') ?></small>
                                <?php else: ?>
                                    <span style="color: #28a745; font-weight: bold;">Approved</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">No book requests found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="rejectModal" class="modal-overlay">
        <div class="modal-box">
            <h3>Reject Book Request</h3>
            <p id="modalBookTitle" style="font-size: 14px; color: #555; margin-bottom: 12px;"></p>

            <form id="rejectForm" method="POST" action="">
                <?= csrf_field() ?>
                <label for="rejection_reason" style="display:block; font-size:13px; font-weight:bold; margin-bottom:6px;">Reason for Rejection *</label>
                <textarea id="rejection_reason" name="rejection_reason" rows="3" placeholder="e.g., Book is out of stock, duplicate title..." required></textarea>

                <div class="modal-actions">
                    <button type="button" class="btn btn-cancel" onclick="closeRejectModal()">Cancel</button>
                    <button type="submit" class="btn btn-reject">Confirm Reject</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal(requestId, bookTitle) {
            document.getElementById('modalBookTitle').textContent = 'Book: "' + bookTitle + '"';
            document.getElementById('rejectForm').action = '<?= base_url('librarian/reject/') ?>' + requestId;
            document.getElementById('rejection_reason').value = '';
            document.getElementById('rejectModal').style.display = 'flex';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('rejectModal');
            if (event.target === modal) {
                closeRejectModal();
            }
        }
    </script>
</body>
</html>
