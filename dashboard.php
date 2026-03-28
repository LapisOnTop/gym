<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // Or wherever the login page is
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f172a;
            --bg-panel: #1e293b;
            --primary: #3b82f6;
            --accent: #10b981;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border: #334155;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--bg-panel);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 24px;
        }

        .logo-container {
            margin-bottom: 40px;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex: 1;
        }

        .nav-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            width: 100%;
            text-align: left;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
        }

        .nav-btn.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.35);
        }

        .user-profile {
            margin-top: auto;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f59e0b, #ec4899);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info p {
            font-size: 14px;
            font-weight: 600;
        }
        .user-info span {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Welcome Message */
        .welcome-header {
             padding: 40px;
             border-bottom: 1px solid var(--border);
             background: rgba(30, 41, 59, 0.5);
             backdrop-filter: blur(10px);
        }
        
        .welcome-header h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .welcome-header p {
            color: var(--text-muted);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            position: relative;
        }

        .tab-content {
            display: none;
            padding: 40px;
            animation: fade-in 0.4s ease-out forwards;
        }

        .tab-content.active {
            display: block;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 400px;
            text-align: center;
            border: 2px dashed var(--border);
            border-radius: 20px;
            background: rgba(30, 41, 59, 0.2);
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .empty-state p {
            color: var(--text-muted);
            max-width: 300px;
        }

        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo">FITCORE</div>
        </div>

        <ul class="nav-links">
            <li><button class="nav-btn active" data-tab="overview">📊 Overview</button></li>
            <li><button class="nav-btn" data-tab="workouts">🏋️ Workouts</button></li>
            <li><button class="nav-btn" data-tab="progress">📈 Progress</button></li>
            <li><button class="nav-btn" data-tab="settings">⚙️ Settings</button></li>
        </ul>

        <div class="user-profile">
            <div class="avatar"><?php echo substr($_SESSION['user_name'], 0, 1); ?></div>
            <div class="user-info">
                <p><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                <span>Pro Member</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-header">
             <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
             <p>Here is what's happening today.</p>
        </div>

        <!-- Tab: Overview -->
        <div id="overview" class="tab-content active">
            <div class="empty-state">
                <div class="empty-state-icon">📊</div>
                <h3>Overview Empty</h3>
                <p>This is where your high-level analytics and daily summary will go.</p>
            </div>
        </div>

        <!-- Tab: Workouts -->
        <div id="workouts" class="tab-content">
            <div class="empty-state">
                <div class="empty-state-icon">🏋️</div>
                <h3>Workouts Empty</h3>
                <p>Your upcoming routines, past logs, and scheduled classes will appear here.</p>
            </div>
        </div>

        <!-- Tab: Progress -->
        <div id="progress" class="tab-content">
            <div class="empty-state">
                <div class="empty-state-icon">📈</div>
                <h3>Progress Empty</h3>
                <p>Track your weight changes, lifting volume, and macro history here.</p>
            </div>
        </div>

        <!-- Tab: Settings -->
        <div id="settings" class="tab-content">
            <div class="empty-state">
                <div class="empty-state-icon">⚙️</div>
                <h3>Settings Empty</h3>
                <p>Manage your account details, notification preferences, and subscription.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navButtons = document.querySelectorAll('.nav-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            navButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remove active from all buttons and tabs
                    navButtons.forEach(b => b.classList.remove('active'));
                    tabContents.forEach(t => t.classList.remove('active'));

                    // Add active to clicked button
                    btn.classList.add('active');

                    // Show corresponding tab
                    const targetTabId = btn.getAttribute('data-tab');
                    const targetTab = document.getElementById(targetTabId);
                    if (targetTab) {
                        targetTab.classList.add('active');
                    }
                });
            });
        });
    </script>
</body>
</html>