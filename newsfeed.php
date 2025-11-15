<?php
session_start();

// Make sure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
$email = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Job Feed | KM Services</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #fff;
      color: #000;
    }

    /* Header */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      border-bottom: 1px solid #ccc;
      background: #fff;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-weight: bold;
      font-size: 20px;
      color: #000000ff;
    }

    .navbar a {
      text-decoration: none;
      color: #333;
      font-size: 15px;
      padding: 0 15px;
    }
    .navbar a:hover {
      color: #0078d7;
    }

    .feed-container {
      display: flex;
      gap: 30px;
      padding: 40px 50px;
    }

    .sidebar {
      width: 30%;
    }

    .search-bar input {
      width: 100%;
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
    }

    .sort-buttons button {
      background: #e0f2f2;
      border: 1px solid #008080;
      color: #008080;
      padding: 8px 15px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 500;
      transition: 0.2s;
      margin-right: 5px;
    }

    .sort-buttons button.active {
      background: #008080;
      color: white;
    }

    .job-card {
      border: 1px solid #ddd;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      cursor: pointer;
      transition: 0.2s;
    }

    .job-card:hover {
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .main-content {
      flex: 1;
      background: #f9fafb;
      border-radius: 10px;
      padding: 30px;
      min-height: 400px;
    }

    .empty-message {
      text-align: center;
      color: #999;
      font-size: 18px;
      margin-top: 50px;
    }

    /* User Icon */
    .user-menu {
      position: absolute;
      right: 20px;
      top: 18px;
    }

    .user-icon img {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      cursor: pointer;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      right: 0;
      top: 40px;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 220px;
      padding: 10px 0;
      z-index: 1000;
    }

    .dropdown-menu a {
      display: block;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
    }

    .dropdown-menu a:hover {
      background: #f3f3f3;
    }
.jobs-container {
    margin-top: 40px; /* spacing from search bar */
}

.job-card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-bottom: 20px;
    transition: 0.2s;
}

.job-card:hover {
    transform: translateY(-4px);
}

.apply-btn {
    margin-top: 15px;
    padding: 10px 18px;
    background: #0e9b83;
    border: none;
    color: #fff;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}

.apply-btn:hover {
    background: #0c8a74;
}
.jobs-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 40px;
}


  </style>
</head>
<body>

<header>
    <div class="logo">KM Services</div>

    <nav class="navbar">
        <a href="newsfeed.php">Home</a>
        <a href="about.php">About Us</a>
    </nav>

    <div class="user-menu">
        <div class="user-icon" onclick="toggleMenu()">
            <img src="img/icon.jpg" alt="User Icon" />
        </div>
        <div class="dropdown-menu" id="dropdownMenu">
            <div class="user-email"><?php echo htmlspecialchars($email); ?></div>
            <a href="profile.php">📄 Profile</a>
            <a href="letsconnect.php">❓ Contact Us</a>
            <a href="logout.php" class="signout">Sign out</a>
        </div>
    </div>
</header>

<div class="feed-container">

    <!-- Sidebar -->
    <div class="sidebar">
      <h3>Find Jobs</h3>

      <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search...">
      </div>

      <h3>Sort by</h3>
      <div class="sort-buttons">
        <button id="sortRelevance" class="active">Relevance</button>
        <button id="sortDate">Date</button>
        <button id="sortSalary">Salary</button>
      </div>

      <div id="jobList"></div>
    </div>

  <?php
$data = file_get_contents("http://localhost/2badmin/api/jobs.php");
$jobs = json_decode($data, true);
?>

<div class="main-content">
    <div class="jobs-container">

        <?php if (empty($jobs)): ?>
            <p>No Jobs Posted.</p>
        <?php else: ?>
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3><?= htmlspecialchars($job['title']); ?></h3>
                    <p><?= htmlspecialchars($job['description']); ?></p>

                    <p><strong>Status:</strong> <?= htmlspecialchars($job['status']); ?></p>
                    <p><strong>Posted:</strong> <?= htmlspecialchars($job['created_at']); ?></p>

<button onclick="applyJob(this, <?= $job['id']; ?>)" class="apply-btn">Apply</button>



                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>




<script>
/* ------------------------------
   LOAD JOBS FROM PHP → JS ARRAY
------------------------------- */

/* ------------------------------
   RENDER JOB LIST
------------------------------- */
function renderJobs(jobs) {
  const jobList = document.getElementById("jobList");
  jobList.innerHTML = "";

  jobs.forEach(job => {
    const card = document.createElement("div");
    card.className = "job-card";
    card.innerHTML = `
      <h4>${job.title}</h4>
      <p>${job.location}</p>
      <p>${job.salary}</p>
    `;
    card.addEventListener("click", () => showDetails(job));
    jobList.appendChild(card);
  });
}

/* ------------------------------
   SHOW JOB DETAILS
------------------------------- */
function showDetails(job) {
  const jobDetails = document.getElementById("jobDetails");
  jobDetails.innerHTML = `
    <h2>${job.title}</h2>
    <p><strong>Company:</strong> ${job.company}</p>
    <p><strong>Location:</strong> ${job.location}</p>
    <p><strong>Salary:</strong> ${job.salary}</p>
    <p><strong>Description:</strong> ${job.description}</p>
  `;
}

/* ------------------------------
   DROPDOWN MENU
------------------------------- */
function toggleMenu() {
  const menu = document.getElementById("dropdownMenu");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.onclick = e => {
  if (!e.target.closest(".user-menu")) {
    document.getElementById("dropdownMenu").style.display = "none";
  }
};


function applyJob(jobId) {
    fetch("http://localhost/2badmin/api/apply_job.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "job_id=" + jobId
    })
    .then(r => r.json())
    .then(res => {
        if (res.status === "success") {
            alert("Application submitted!");
            location.reload();
        } else if (res.status === "exists") {
            alert("You already applied.");
        } else {
            alert("Error submitting application.");
        }
    });
}





</script>

</body>
</html>
