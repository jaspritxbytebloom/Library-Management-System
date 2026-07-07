<aside class="sidebar" id="appSidebar">
  <div class="sidebar-brand">
    <i class="bi bi-book-half"></i> <span>LibrarySys</span>
  </div>
  <ul class="nav flex-column sidebar-nav">
    <li class="nav-item">
      <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= in_array($currentPage, ['list.php'], true) && str_contains($_SERVER['SCRIPT_NAME'], '/books/') ? 'active' : '' ?>" href="<?= APP_URL ?>/books/list.php">
        <i class="bi bi-journal-bookmark"></i> Books
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= str_contains($_SERVER['SCRIPT_NAME'], '/members/') ? 'active' : '' ?>" href="<?= APP_URL ?>/members/list.php">
        <i class="bi bi-people"></i> Members
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= str_contains($_SERVER['SCRIPT_NAME'], '/transactions/') && $currentPage === 'issue.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/transactions/issue.php">
        <i class="bi bi-box-arrow-right"></i> Issue Book
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $currentPage === 'history.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/transactions/history.php">
        <i class="bi bi-clock-history"></i> Transaction History
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $currentPage === 'overdue.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/reports/overdue.php">
        <i class="bi bi-exclamation-triangle"></i> Overdue Report
      </a>
    </li>
    <li class="nav-item mt-3">
      <a class="nav-link text-danger" href="<?= APP_URL ?>/logout.php">
        <i class="bi bi-box-arrow-left"></i> Logout
      </a>
    </li>
  </ul>
</aside>
