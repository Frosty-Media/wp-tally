<?php

declare(strict_types=1);

use FrostyMedia\WpTally\Stats\Table;

$data ??= [];

?>
<div class="wrap">
<h1>WP Tally Stats</h1>
<?php
$table = new Table();
$table->prepare_items();
$table->display();
?>
<h2>User Activity</h2>
<table id="activityTable" class="widefat striped fixed">
    <thead>
    <tr>
        <th scope="col">User</th>
        <th scope="col">View Type</th>
        <th scope="col">IP Address</th>
        <th scope="col">Count</th>
        <th scope="col">Clear</th>
    </tr>
    </thead>
    <tbody></tbody>
</table>

<h2>Chart: Views per User (Grouped by View Type)</h2>
<canvas id="userChart" role="img" aria-label="Bar chart of views per user. The User Activity table lists the same numbers."></canvas>

<h2>Chart: Views per IP Address (Grouped by View Type)</h2>
<canvas id="ipChart" role="img" aria-label="Bar chart of views per IP address. The User Activity table lists the same numbers."></canvas>
</div>

<script>
  /**
   * @typedef {Object} ViewType
   * @property {Object.<string, number>} api
   * @property {Object.<string, number>} shortcode
   */

  /**
   * @typedef {Object} User
   * @property {number} total_count
   * @property {ViewType} view
   */

  /**
   * @typedef {Object} Data
   * @property {number} total_count
   * @property {Object.<string, User>} users
   * @property {string} db_version
   */

  /** @type {Data} */
  const data = <?php echo json_encode($data, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP) ?>

  const tbody = document.querySelector('#activityTable tbody')
  const url = window.location.href
  const nonce = '<?php echo wp_create_nonce('_wp_tally_nonce'); ?>'

  const usernames = []
  const viewTypes = new Set()
  const userViewTypeMap = {}
  const ipViewMap = {}  // { ip: { viewType: count } }

  // Populate table + aggregate data
  for (const [username, userData] of Object.entries(data.users)) {
    usernames.push(username)
    userViewTypeMap[username] = {}

    for (const [viewType, ipData] of Object.entries(userData.view)) {
      viewTypes.add(viewType)

      let viewTotal = 0

      for (const [ip, count] of Object.entries(ipData)) {
        viewTotal += count

        // Table row
        const row = tbody.insertRow()
        for (const text of [username, viewType, ip, count]) {
          row.insertCell().textContent = text
        }

        const clearUrl = new URL(url)
        clearUrl.searchParams.set('_wpnonce', nonce)
        clearUrl.searchParams.set('_wp_tally_clear_user', '1')
        clearUrl.searchParams.set('username', username)
        clearUrl.searchParams.set('ip', ip)
        clearUrl.searchParams.set('view', viewType)

        const link = document.createElement('a')
        link.href = clearUrl.toString()
        link.textContent = `Clear ${ip} stats`
        row.insertCell().append(link)

        // IP-based aggregation
        if (!ipViewMap[ip]) ipViewMap[ip] = {}
        ipViewMap[ip][viewType] = (ipViewMap[ip][viewType] || 0) + count
      }

      userViewTypeMap[username][viewType] = viewTotal
    }
  }

  // Prepare user view type chart
  const userChartDatasets = Array.from(viewTypes).map(viewType => {
    return {
      label: viewType,
      backgroundColor: viewType === 'api' ? '#36a2eb' : '#4bc0c0',
      data: usernames.map(username => userViewTypeMap[username][viewType] || 0)
    }
  })

  new Chart(document.getElementById('userChart'), {
    type: 'bar',
    data: {
      labels: usernames,
      datasets: userChartDatasets
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
    }
  })

  // Prepare IP-based chart
  const ipAddresses = Object.keys(ipViewMap)
  const ipChartDatasets = Array.from(viewTypes).map(viewType => {
    return {
      label: viewType,
      backgroundColor: viewType === 'api' ? '#ff6384' : '#ffcd56',
      data: ipAddresses.map(ip => ipViewMap[ip][viewType] || 0)
    }
  })

  new Chart(document.getElementById('ipChart'), {
    type: 'bar',
    data: {
      labels: ipAddresses,
      datasets: ipChartDatasets
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
    }
  })
</script>

