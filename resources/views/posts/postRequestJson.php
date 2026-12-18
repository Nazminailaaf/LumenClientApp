<html>
  <head>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>List Post</h1>
      <?php if (!empty($error)) { ?>
        <div class="alert alert-danger">Gagal terhubung ke Web Service: <?php echo htmlspecialchars($error); ?></div>
      <?php } elseif (!isset($result['id'])) { ?>
        <div class="alert alert-warning">
          Post gagal dibuat. HTTP status: <?php echo htmlspecialchars($status); ?><br>
          Response dari Web Service: <?php echo htmlspecialchars($raw); ?>
        </div>
      <?php } else { ?>
        <table class="table table-striped">
          <tbody>
            <tr>
              <td>ID</td>
              <td><?php echo htmlspecialchars($result['id']); ?></td>
            </tr>
            <tr>
              <td>User ID</td>
              <td><?php echo htmlspecialchars($result['user_id']); ?></td>
            </tr>
            <tr>
              <td>Title</td>
              <td><?php echo htmlspecialchars($result['title']); ?></td>
            </tr>
            <tr>
              <td>Content</td>
              <td><?php echo htmlspecialchars($result['content']); ?></td>
            </tr>
            <tr>
              <td>Status</td>
              <td><?php echo htmlspecialchars($result['status']); ?></td>
            </tr>
            <tr>
              <td>Created At</td>
              <td><?php echo htmlspecialchars($result['created_at']); ?></td>
            </tr>
            <tr>
              <td>Updated At</td>
              <td><?php echo htmlspecialchars($result['updated_at']); ?></td>
            </tr>
          </tbody>
        </table>
      <?php } ?>
    </div>
  </body>
</html>