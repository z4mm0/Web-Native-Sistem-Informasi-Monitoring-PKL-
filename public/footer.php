  </div> <!-- .container -->
  <script src="../js/main.js"></script>
  <?php
  if (!empty($extra_js)) {
    if (is_array($extra_js)) {
      foreach ($extra_js as $js) {
        echo '<script src="' . htmlspecialchars($js) . '"></script>';
      }
    } else {
      echo '<script src="' . htmlspecialchars($extra_js) . '"></script>';
    }
  }
  ?>
</body>
</html>
