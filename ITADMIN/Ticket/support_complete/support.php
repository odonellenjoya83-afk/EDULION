<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

/**
 * Assumptions (matches your project):
 * - db_config.php exposes a PDO instance in $pdo (recommended)
 *   OR exposes $conn as PDO
 *
 * We'll support both safely.
 */
$pdo = $pdo ?? ($conn ?? null);
if (!($pdo instanceof PDO)) {
    die("Database connection not found. Make sure db_config.php defines \$pdo (PDO).");
}

// Filters (safe whitelist)
$allowedStatus   = ['all', 'open', 'in_progress', 'resolved'];
$allowedCategory = ['all', 'payment', 'login', 'data_error', 'whatsapp', 'other'];
$allowedPriority = ['all', 'urgent', 'high', 'normal', 'low'];

$filter_status   = $_GET['status'] ?? 'all';
$filter_category = $_GET['category'] ?? 'all';
$filter_priority = $_GET['priority'] ?? 'all';

if (!in_array($filter_status, $allowedStatus, true)) $filter_status = 'all';
if (!in_array($filter_category, $allowedCategory, true)) $filter_category = 'all';
if (!in_array($filter_priority, $allowedPriority, true)) $filter_priority = 'all';

// --------------------
// Fetch tickets (PDO)
// --------------------
$params = [];
$where = " WHERE 1=1 ";

if ($filter_status !== 'all') {
    $where .= " AND t.status = :status ";
    $params[':status'] = $filter_status;
}
if ($filter_category !== 'all') {
    $where .= " AND t.category = :category ";
    $params[':category'] = $filter_category;
}
if ($filter_priority !== 'all') {
    $where .= " AND t.priority = :priority ";
    $params[':priority'] = $filter_priority;
}

$sqlTickets = "
    SELECT 
        t.*,
        u.full_name AS submitter_name,
        u.role AS submitter_role,
        s.school_name
    FROM support_tickets t
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN schools s ON t.school_id = s.id
    $where
    ORDER BY 
        FIELD(t.priority,'urgent','high','normal','low') ASC,
        t.created_at DESC
    LIMIT 50
";

$tickets = [];
try {
    $stmt = $pdo->prepare($sqlTickets);
    $stmt->execute($params);
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    // Fail gracefully: show no tickets but page still loads
    $tickets = [];
}

// --------------------
// Ticket stats (PDO)
// --------------------
$stats = ['open_tickets' => 0, 'in_progress' => 0, 'resolved' => 0, 'urgent' => 0];

$sqlStats = "
    SELECT
        SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) AS open_tickets,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
        SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) AS urgent
    FROM support_tickets
";
try {
    $stmt2 = $pdo->query($sqlStats);
    $row = $stmt2->fetch(PDO::FETCH_ASSOC);
    if ($row) $stats = array_merge($stats, $row);
} catch (Throwable $e) {
    // keep defaults
}

// Helper: keep selected in filters
function selected($val, $current) {
    return ($val === $current) ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang ?? 'en'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang === 'en' ? 'Support & Help Desk' : 'Support et Assistance'); ?> - EDULION</title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; border-left: 4px solid; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-card.blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .stat-card.gold { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .stat-card.green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .stat-card.red { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .stat-card h4 { color: #374151; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin: 0.5rem 0; }

        .ticket-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-left: 4px solid;
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .ticket-card:hover { box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .ticket-card.urgent { border-left-color: #ef4444; }
        .ticket-card.high { border-left-color: #f59e0b; }
        .ticket-card.normal { border-left-color: #2563eb; }
        .ticket-card.low { border-left-color: #10b981; }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-block;
        }
        .badge-open { background: #dbeafe; color: #1e40af; }
        .badge-in_progress { background: #fef3c7; color: #92400e; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .badge-urgent { background: #fee2e2; color: #991b1b; }
        .badge-high { background: #fef3c7; color: #92400e; }
        .badge-normal { background: #dbeafe; color: #1e40af; }
        .badge-low { background: #f3f4f6; color: #4b5563; }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
            font-size: 0.875rem;
        }
        .btn-blue { background: #2563eb; color: white; }

        .filter-bar {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<?php
// Fix header/sidebar include paths for this folder depth:
require_once __DIR__ . '/../../ITAdmin_header.php';
?>
<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">
        <h1 style="color: #2563eb; font-size: 2rem; margin-bottom: 0.5rem;">
            🎧 <?php echo ($lang === 'en' ? 'Support & Help Desk' : 'Support et Assistance'); ?>
        </h1>
        <p style="color: #6b7280; margin-bottom: 2rem;">
            <?php echo ($lang === 'en'
                ? 'Manage support tickets from schools, parents, teachers, and admins'
                : 'Gérer les tickets de support des écoles, parents, enseignants et admins'); ?>
        </p>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <h4><?php echo ($lang === 'en' ? 'Open Tickets' : 'Tickets Ouverts'); ?></h4>
                <div class="number" style="color: #2563eb;"><?php echo (int)$stats['open_tickets']; ?></div>
                <p style="font-size: 0.8125rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Awaiting response' : 'En attente réponse'); ?></p>
            </div>
            <div class="stat-card gold">
                <h4><?php echo ($lang === 'en' ? 'In Progress' : 'En Cours'); ?></h4>
                <div class="number" style="color: #f59e0b;"><?php echo (int)$stats['in_progress']; ?></div>
                <p style="font-size: 0.8125rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Being worked on' : 'En traitement'); ?></p>
            </div>
            <div class="stat-card green">
                <h4><?php echo ($lang === 'en' ? 'Resolved' : 'Résolus'); ?></h4>
                <div class="number" style="color: #10b981;"><?php echo (int)$stats['resolved']; ?></div>
                <p style="font-size: 0.8125rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Total resolved' : 'Total résolus'); ?></p>
            </div>
            <div class="stat-card red">
                <h4><?php echo ($lang === 'en' ? 'Urgent' : 'Urgents'); ?></h4>
                <div class="number" style="color: #ef4444;"><?php echo (int)$stats['urgent']; ?></div>
                <p style="font-size: 0.8125rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Requires attention' : 'Nécessite attention'); ?></p>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-bar">
            <form method="GET" action="">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display:block; font-weight:600; margin-bottom:0.5rem;">
                            <?php echo ($lang === 'en' ? 'Status' : 'Statut'); ?>
                        </label>
                        <select name="status" style="width:100%; padding:0.75rem; border:2px solid #e5e7eb; border-radius:0.5rem;">
                            <option value="all" <?php echo selected('all', $filter_status); ?>><?php echo ($lang === 'en' ? 'All Statuses' : 'Tous Statuts'); ?></option>
                            <option value="open" <?php echo selected('open', $filter_status); ?>><?php echo ($lang === 'en' ? 'Open' : 'Ouvert'); ?></option>
                            <option value="in_progress" <?php echo selected('in_progress', $filter_status); ?>><?php echo ($lang === 'en' ? 'In Progress' : 'En Cours'); ?></option>
                            <option value="resolved" <?php echo selected('resolved', $filter_status); ?>><?php echo ($lang === 'en' ? 'Resolved' : 'Résolu'); ?></option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block; font-weight:600; margin-bottom:0.5rem;">
                            <?php echo ($lang === 'en' ? 'Category' : 'Catégorie'); ?>
                        </label>
                        <select name="category" style="width:100%; padding:0.75rem; border:2px solid #e5e7eb; border-radius:0.5rem;">
                            <option value="all" <?php echo selected('all', $filter_category); ?>><?php echo ($lang === 'en' ? 'All Categories' : 'Toutes Catégories'); ?></option>
                            <option value="payment" <?php echo selected('payment', $filter_category); ?>><?php echo ($lang === 'en' ? 'Payment Issues' : 'Problèmes Paiement'); ?></option>
                            <option value="login" <?php echo selected('login', $filter_category); ?>><?php echo ($lang === 'en' ? 'Login Issues' : 'Problèmes Connexion'); ?></option>
                            <option value="data_error" <?php echo selected('data_error', $filter_category); ?>><?php echo ($lang === 'en' ? 'Data Error' : 'Erreur Données'); ?></option>
                            <option value="whatsapp" <?php echo selected('whatsapp', $filter_category); ?>><?php echo ($lang === 'en' ? 'WhatsApp Issues' : 'Problèmes WhatsApp'); ?></option>
                            <option value="other" <?php echo selected('other', $filter_category); ?>><?php echo ($lang === 'en' ? 'Other' : 'Autre'); ?></option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block; font-weight:600; margin-bottom:0.5rem;">
                            <?php echo ($lang === 'en' ? 'Priority' : 'Priorité'); ?>
                        </label>
                        <select name="priority" style="width:100%; padding:0.75rem; border:2px solid #e5e7eb; border-radius:0.5rem;">
                            <option value="all" <?php echo selected('all', $filter_priority); ?>><?php echo ($lang === 'en' ? 'All Priorities' : 'Toutes Priorités'); ?></option>
                            <option value="urgent" <?php echo selected('urgent', $filter_priority); ?>><?php echo ($lang === 'en' ? 'Urgent' : 'Urgent'); ?></option>
                            <option value="high" <?php echo selected('high', $filter_priority); ?>><?php echo ($lang === 'en' ? 'High' : 'Élevé'); ?></option>
                            <option value="normal" <?php echo selected('normal', $filter_priority); ?>><?php echo ($lang === 'en' ? 'Normal' : 'Normal'); ?></option>
                            <option value="low" <?php echo selected('low', $filter_priority); ?>><?php echo ($lang === 'en' ? 'Low' : 'Faible'); ?></option>
                        </select>
                    </div>

                    <div style="display:flex; align-items:flex-end;">
                        <button type="submit" class="btn btn-blue" style="width:100%;">
                            <?php echo ($lang === 'en' ? 'Apply Filters' : 'Appliquer Filtres'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tickets List -->
        <h3 style="margin-bottom: 1rem; color: #374151;">
            <?php echo ($lang === 'en' ? 'Support Tickets' : 'Tickets de Support'); ?> (<?php echo count($tickets); ?>)
        </h3>

        <?php if (empty($tickets)): ?>
            <div style="background:#f0fdf4; padding:2rem; text-align:center; border-radius:10px; border-left:4px solid #10b981;">
                <p style="color:#065f46; font-size:1.125rem; margin:0;">
                    ✅ <?php echo ($lang === 'en' ? 'No tickets found' : 'Aucun ticket trouvé'); ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($tickets as $ticket): ?>
                <?php
                    $ticketId = (int)($ticket['id'] ?? 0);
                    $priority = $ticket['priority'] ?? 'normal';
                    if (!in_array($priority, ['urgent','high','normal','low'], true)) $priority = 'normal';

                    $status = $ticket['status'] ?? 'open';
                    if (!in_array($status, ['open','in_progress','resolved'], true)) $status = 'open';

                    $status_labels = [
                        'open' => $lang === 'en' ? 'OPEN' : 'OUVERT',
                        'in_progress' => $lang === 'en' ? 'IN PROGRESS' : 'EN COURS',
                        'resolved' => $lang === 'en' ? 'RESOLVED' : 'RÉSOLU'
                    ];
                ?>
                <div class="ticket-card <?php echo htmlspecialchars($priority); ?>"
                     onclick="window.location.href='ticket_detail.php?id=<?php echo $ticketId; ?>'">

                    <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:0.75rem;">
                        <div style="flex:1;">
                            <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem; flex-wrap:wrap;">
                                <h4 style="color:#374151; font-size:1rem; margin:0;">
                                    #<?php echo $ticketId; ?> - <?php echo htmlspecialchars($ticket['subject'] ?? ''); ?>
                                </h4>

                                <span class="badge badge-<?php echo htmlspecialchars($status); ?>">
                                    <?php echo $status_labels[$status]; ?>
                                </span>

                                <span class="badge badge-<?php echo htmlspecialchars($priority); ?>">
                                    <?php echo strtoupper($priority); ?>
                                </span>
                            </div>

                            <p style="font-size:0.875rem; color:#6b7280; margin:0 0 0.5rem;">
                                <?php
                                    $desc = (string)($ticket['description'] ?? '');
                                    $short = mb_strlen($desc) > 150 ? mb_substr($desc, 0, 150) . '...' : $desc;
                                    echo htmlspecialchars($short);
                                ?>
                            </p>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1rem; font-size:0.8125rem; color:#6b7280;">
                        <div>
                            <strong><?php echo ($lang === 'en' ? 'Submitted by' : 'Soumis par'); ?>:</strong><br>
                            <?php echo htmlspecialchars($ticket['submitter_name'] ?? 'N/A'); ?>
                            (<?php echo htmlspecialchars(ucfirst($ticket['submitter_role'] ?? 'user')); ?>)
                        </div>
                        <div>
                            <strong><?php echo ($lang === 'en' ? 'School' : 'École'); ?>:</strong><br>
                            <?php echo htmlspecialchars($ticket['school_name'] ?? 'N/A'); ?>
                        </div>
                        <div>
                            <strong><?php echo ($lang === 'en' ? 'Category' : 'Catégorie'); ?>:</strong><br>
                            <?php
                                $cat = (string)($ticket['category'] ?? '');
                                echo htmlspecialchars(ucfirst(str_replace('_', ' ', $cat)));
                            ?>
                        </div>
                        <div>
                            <strong><?php echo ($lang === 'en' ? 'Created' : 'Créé'); ?>:</strong><br>
                            <?php
                                $created = $ticket['created_at'] ?? null;
                                echo $created ? date('M d, Y H:i', strtotime($created)) : 'N/A';
                            ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </main>
</div>
</body>
</html>
