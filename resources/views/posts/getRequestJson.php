<html>
  <head>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>List Post</h1>
      <?php if (!empty($error)) { ?>
        <div class="alert alert-danger">Gagal terhubung ke Web Service: <?php echo htmlspecialchars($error); ?></div>
      <?php } ?>
      <table class="table table-striped">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Title</th>
            <th>Status</th>
            <th>Content</th>
            <th>Created At</th>
            <th>Updated At</th>
          </tr>
        </thead>
        <tbody>
          <?php
            foreach ($results as $result) {
              echo "<tr>";
              echo "<td>".htmlspecialchars($result['id'])."</td>";
              echo "<td>".htmlspecialchars($result['user_id'])."</td>";
              echo "<td>".htmlspecialchars($result['title'])."</td>";
              echo "<td>".htmlspecialchars($result['status'])."</td>";
              echo "<td>".htmlspecialchars($result['content'])."</td>";
              echo "<td>".htmlspecialchars($result['created_at'])."</td>";
              echo "<td>".htmlspecialchars($result['updated_at'])."</td>";
              echo "</tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </body>
</html>