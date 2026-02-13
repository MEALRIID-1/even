<?php
// Connexion à la base de données
include '../../core/config.php';

try {
    // Récupérer les transactions
    $sql = 'SELECT * FROM transactions ORDER BY date_transaction DESC';
    $stmt = $bdd->query($sql); // $bdd est ton objet PDO
    $transactions = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $transactions[] = $row;
    }
} catch (PDOException $e) {
    die('Erreur de base de données : '.$e->getMessage());
}
?>

<section class="manage manage_finance">
    <div class="container mt-5">
        <h2 class="text-center">Gestion des Finances</h2>
        <div class="row">
            <div class="col-md-4">
                <h4>Ajouter une transaction</h4>
                <form id="transactionForm">
                    <div class="mb-3">
                        <label>Type</label>
                        <select id="type" class="form-control" name="type">
                            <option value="revenu">Revenu</option>
                            <option value="depense">Dépense</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Montant</label>
                        <input type="number" id="montant" class="form-control" name="montant" required>
                    </div>
                    <div class="mb-3">
                        <label>Mode de paiement</label>
                        <select id="mode_paiement" class="form-control" name="mode_paiement">
                            <option value="CB">Carte Bancaire</option>
                            <option value="PayPal">PayPal</option>
                            <option value="Virement">Virement</option>
                            <option value="Espèces">Espèces</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Ajouter</button>
                </form>
            </div>
            <div class="col-md-8">
                <h4>Historique des Transactions</h4>
                <div class="btn_col-md-8">  
                    <button id="exportCSV" class="btn btn-secondary">Exporter CSV</button>
                </div>
                
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Montant (XAF)</th>
                            <th>Mode de Paiement</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="transactionsBody">
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['type']); ?></td>
                                <td><?= htmlspecialchars($t['montant']); ?> </td>
                                <td><?= htmlspecialchars($t['mode_paiement']); ?></td>
                                <td><?= htmlspecialchars($t['date_transaction']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
            </div>
        </div>
        <canvas id="financeChart" width="400" height="100"></canvas>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script> -->




<script>
$(document).ready(function () {
    let financeChart = null;
    let transactions = <?php echo json_encode($transactions); ?>; // ✅ Déclaration globale

    // Charger le graphique au chargement de la page
    updateChart();

    $("#transactionForm").submit(function (event) {
        event.preventDefault();

        let formData = {
            type: $("#type").val(),
            montant: $("#montant").val(),
            mode_paiement: $("#mode_paiement").val()
        };

        $.ajax({
            type: "POST",
            url: "../../core/handler/transaction/Set_transaction.php",
            data: formData,
            success: function (response) {
                alert("Transaction ajoutée !");
                location.reload(); // Recharger la page pour afficher la nouvelle transaction
            },
            error: function () {
                alert("Erreur lors de l'ajout.");
            }
        });
    });

    function updateChart() {
        let revenus = transactions.filter(t => t.type === 'revenu')
                                  .reduce((acc, t) => acc + parseFloat(t.montant), 0);

        let depenses = transactions.filter(t => t.type === 'depense')
                                   .reduce((acc, t) => acc + parseFloat(t.montant), 0);

        let ctx = document.getElementById("financeChart").getContext("2d");

        if (financeChart) {
            financeChart.destroy();
        }

        financeChart = new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["Revenus", "Dépenses"],
                datasets: [{
                    label: "Montant (XAF)",
                    data: [revenus, depenses],
                    backgroundColor: ["green", "red"]
                }]
            }
        });
    }

    // ✅ fonctions export CSV
    $("#exportCSV").click(function() {
    // Prepare the data as an array of arrays (rows)
    const data = [
        ["Type", "Montant", "Mode de Paiement", "Date"] // Header row
    ];

    transactions.forEach(t => {
        const montant = parseFloat(t.montant).toFixed(2);
        const dateTransaction = new Date(t.date_transaction).toLocaleDateString('fr-FR'); // Use French date format

        data.push([t.type, montant, t.mode_paiement, dateTransaction]);
    });

    // Create a new workbook
    const wb = XLSX.utils.book_new();

    // Create a new worksheet and add the data
    const ws = XLSX.utils.aoa_to_sheet(data);

    // Add the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, "Transactions");

    // Generate a blob from the workbook
    const wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
    const blob = new Blob([new Uint8Array(wbout)], { type: 'application/octet-stream' });

    // Create a download link and trigger the download
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = "transactions.xlsx";  // Change file extension to .xlsx
    link.click();
});



});
</script>
