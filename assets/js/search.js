// Function for Ajax Autocomplete using Fetch API
function showSuggestions(query) {
    const suggestionBox = document.getElementById("suggestions");

    if (query.length < 2) {
        suggestionBox.innerHTML = "";
        suggestionBox.style.display = "none";
        return;
    }

    // This meets the Fetch API requirement 
    fetch("search_ajax.php?q=" + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                suggestionBox.style.display = "block";
                let list = "";
                data.forEach(item => {
                    list += `<div class="suggestion-item" onclick="selectItem('${item}')">${item}</div>`;
                });
                suggestionBox.innerHTML = list;
            } else {
                suggestionBox.style.display = "none";
            }
        });
}

function selectItem(val) {
    document.getElementById('searchBox').value = val;
    document.getElementById('suggestions').style.display = 'none';
}