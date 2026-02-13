function searchEvent() {
    let query = document.getElementById("searchInput").value;

    if (query.length > 1) {
        let xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (this.readyState === 4 && this.status === 200) {
                document.getElementById("searchResults").innerHTML = this.responseText;
            }
        };
        xhr.open("POST", "../core/handler/search.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.send("query=" + encodeURIComponent(query));
    } else {
        document.getElementById("searchResults").innerHTML = ""; // Effacer les résultats si le champ est vide
    }
}
