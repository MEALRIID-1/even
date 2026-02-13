<section class="manage manage_dashboard">
    <header>
        <h1>TABLEAU DE BORD DES EVENEMENTS</h1>
    </header>

    <main>
        <section>
            <h2>Filtrer par Date</h2>
            <form id="date-filter-form">
                <label for="start-date">Date de début:</label>
                <input type="date" id="start-date" required>
                <label for="end-date">Date de fin:</label>
                <input type="date" id="end-date" required>
                <button type="submit">Filtrer</button>
            </form>
        </section>
        <section>
            <h2>Graphique des Ventes</h2>
            <canvas id="salesChart" width="800" height="100"></canvas>
        </section>

        <section>
            <h2>Statistiques Clés</h2>
            <div id="stats">
                <div class="stat-item">
                    <h3>Ventes Totales</h3>
                    <p id="total-ventes">30</p>
                </div>
                <div class="stat-item">
                    <h3>Revenu Total</h3>
                    <p id="total-revenu">5 540 200 <span>xaf</span></p>
                </div>
                <div class="stat-item">
                    <h3>Événements à Venir</h3>
                    <p id="evenements-en-cours">10</p>
                </div>
            </div>
        </section>

        <!-- <section>
            <h2>Liste des Derniers Événements</h2>
            <table id="events-table">
                <thead>
                    <tr>
                        <th>Nom de l'Événement</th>
                        <th>Date</th>
                        <th>Ventes</th>
                    </tr>
                </thead>
                <tbody id="events-tbody">
                     Les événements seront chargés ici -->
                </tbody>
            </table>
        </section> 
</section>   