<section class="manage manage_complement">
    <header>
        <h1>GESTION DES SERVICES COMPLEMENTAIRES</h1>
    </header>

    <main>
        <section class="content_add_service">
            <section class="add">
                <h2>Ajouter un Service de Transport</h2>
                <form id="transport-form">
                    <label for="transport-type">Type de Transport:</label>
                    <input type="text" id="transport-type" required>
                    <label for="transport-provider">Fournisseur:</label>
                    <input type="text" id="transport-provider" required>
                    <label for="transport-cost">Coût (XAF):</label>
                    <input type="number" id="transport-cost" required><br>
                    <button type="submit">Ajouter Transport</button>
                </form>
            </section>

            <section class="add">
                <h2>Ajouter un Service d'Hébergement</h2>
                <form id="accommodation-form">
                    <label for="accommodation-name">Nom de l'Hébergement:</label>
                    <input type="text" id="accommodation-name" required>
                    <label for="accommodation-address">Adresse:</label>
                    <input type="text" id="accommodation-address" required>
                    <label for="accommodation-price">Prix par Nuit (XAF):</label>
                    <input type="number" id="accommodation-price" required><br>
                    <button type="submit">Ajouter Hébergement</button>
                </form>
            </section>
        </section>
        <section>
            <h2>Services Disponibles</h2>
            <h3>Transports</h3>
            <ul id="transport-list">
                <!-- Les transports seront affichés ici -->
            </ul>

            <h3>Hébergements</h3>
            <ul id="accommodation-list">
                <!-- Les hébergements seront affichés ici -->
            </ul>
        </section>
    </main>
</section>