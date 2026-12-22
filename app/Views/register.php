<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - Library App</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    body {
      background-color: #f3f4f6;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .auth-card {
      background-color: #ffffff;
      width: 100%;
      max-width: 420px;
      padding: 36px 32px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .auth-header {
      text-align: center;
      margin-bottom: 28px;
    }

    .auth-header h1 {
      font-size: 24px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 8px;
    }

    .auth-header p {
      font-size: 14px;
      color: #6b7280;
    }

    .alert-error {
      background-color: #fee2e2;
      color: #b91c1c;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 14px;
      margin-bottom: 18px;
      border: 1px solid #fecaca;
    }

    .alert-error ul {
      margin-left: 18px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      font-weight: 500;
      color: #374151;
      margin-bottom: 6px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px 14px;
      font-size: 14px;
      color: #111827;
      background-color: #ffffff;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-group input[readonly] {
      background-color: #f9fafb;
      color: #6b7280;
      cursor: not-allowed;
    }

    .form-group input::placeholder {
      color: #9ca3af;
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .btn-submit {
      width: 100%;
      padding: 12px;
      margin-top: 6px;
      background-color: #2563eb;
      color: #ffffff;
      font-size: 15px;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .btn-submit:hover {
      background-color: #1d4ed8;
    }

    .switch-prompt {
      text-align: center;
      margin-top: 24px;
      font-size: 14px;
      color: #6b7280;
    }

    .switch-prompt a {
      color: #2563eb;
      text-decoration: none;
      font-weight: 600;
    }

    .switch-prompt a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="auth-card">
    <div class="auth-header">
      <h1>Create an Account</h1>
      <p>Please fill in your details to register.</p>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert-error">
        <ul>
          <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('/register') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="johndoe" value="<?= old('username') ?>" required>
      </div>

      <div class="form-group">
        <label for="user_email">Email</label>
        <input type="email" id="user_email" name="user_email" placeholder="you@example.com" value="<?= old('user_email') ?>" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" minlength="8" required>
      </div>

      <div class="form-group">
        <label for="user_role">Role</label>
        <select id="user_role" name="user_role" required>
          <option value="" disabled <?= old('user_role') ? '' : 'selected' ?>>Select a role</option>
          <option value="reader" <?= old('user_role') === 'reader' ? 'selected' : '' ?>>Reader</option>
          <option value="librarian" <?= old('user_role') === 'librarian' ? 'selected' : '' ?>>Librarian</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">Sign Up</button>
    </form>

    <div class="switch-prompt">
      Already have an account? <a href="<?= base_url('/') ?>">Sign in</a>
    </div>
  </div>

</body>
</html>
