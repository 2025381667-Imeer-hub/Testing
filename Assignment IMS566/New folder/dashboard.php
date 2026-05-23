<!-- Dashboard Page -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootsrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootsrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NavBar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="#">
      <span class="edu-text">Edu</span>Track Dashboard
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button> 
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <!-- Dark Mode Toggle --> 
       <div class="d-flex">
            <button class="dark-mode-toggle" id="darkModeToggle" title="Toggle Dark Mode">
                <i class="bi bi-moon-stars-fill" id="darkModeIcon"></i>
            </button>
       </div>
    </div>
  </div>
</nav>
<main class="content px-3 py-4">
  <div class="container-fluid">

    <!-- Welcome Section -->
    <div class="mb-4">
      <h2 class="fw-bold">Welcome back, Imeer!</h2>
      <p class="text-muted mb-0">
        Here’s a quick overview of your academic progress. Stay consistent and keep improving!
      </p>
    </div>

    <!-- Dashboard Title -->
    <div class="mb-3">
      <h3 class="fw-bold fs-4 mb-3">Task Dashboard</h3>

      <!-- FIRST ROW -->
      <div class="row g-3">
        
        <!-- GPA Card -->
        <div class="col-12 col-md-4">
          <div class="card shadow">
            <div class="card-body py-4">
              <h6 class="mb-2 fw-bold">Current GPA</h6>
              <p class="fw-bold mb-2 fs-4">3.67</p>
              <div class="m-0">
                <span class="badge bg-success me-2">+0.20</span>
                <span class="fw-bold">Improved from last semester</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Assignments Card -->
        <div class="col-12 col-md-4">
          <div class="card shadow">
            <div class="card-body py-4">
              <h6 class="mb-2 fw-bold">Assignments</h6>
              <p class="fw-bold mb-2 fs-4">8 / 12 Completed</p>
              <div class="m-0">
                <span class="badge bg-warning text-dark me-2">4 Pending</span>
                <span class="fw-bold">Due this week</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Attendance Card -->
        <div class="col-12 col-md-4">
          <div class="card shadow">
            <div class="card-body py-4">
              <h6 class="mb-2 fw-bold">Attendance</h6>
              <p class="fw-bold mb-2 fs-4">92%</p>
              <div class="m-0">
                <span class="badge bg-success me-2">Good</span>
                <span class="fw-bold">Keep it up</span>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- SECOND ROW -->
      <div class="row g-3 mt-1">

        <!-- Performance Overview Card -->
        <div class="col-12 col-md-8">
          <div class="card shadow">
            <div class="card-body py-5">
              <h6 class="fw-bold">Performance Overview</h6>
              <p class="text-muted">
                 Place a chart here (GPA trend, subject performance, etc.)
              </p>
            </div>
          </div>
        </div>

        <!-- Upcoming Deadlines Card -->
        <div class="col-12 col-md-4">
          <div class="card shadow">
            <div class="card-body py-5">
              <h6 class="fw-bold">Upcoming Deadlines</h6>
              <p class="text-muted">
                 Place a chart here (GPA trend, subject performance, etc.)
              </p>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</main>
    <!-- Bootsrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- Dark Mode Switch --> 
      <script>
        //reference element
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = document.getElementById('darkModeIcon');
        const htmlElement = document.documentElement;

        //check theme
        const currentTheme = localStorage.getItem('theme') || 'light';
        htmlElement.setAttribute('data-bs-theme', currentTheme);
        updateIcon(currentTheme);

        //toggle dark mode
        darkModeToggle.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            htmlElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        //update icon
        function updateIcon(theme) {
            if (theme === 'dark') {
                darkModeIcon.className = 'bi bi-brightness-high-fill';
            } else {
                darkModeIcon.className = 'bi bi-moon-stars-fill';
            }
        }
      </script>
</body>
</html>