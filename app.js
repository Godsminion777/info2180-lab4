document.addEventListener('DOMContentLoaded', function() {
    
    // Select the form, search button, search field, and result div
    const searchForm = document.getElementById('search-form');
    const searchField = document.getElementById('search-field');
    const resultDiv = document.getElementById('result');

    // Listen for the form 'submit' event
    searchForm.addEventListener('submit', function(event) {
        // Prevent the form from submitting in the traditional way
        event.preventDefault();

        // Get the search query from the text field and trim whitespace
        const searchQuery = searchField.value.trim();

        
        const url = 'superheroes.php?query=' + encodeURIComponent(searchQuery);

        // Use fetch to make the AJAX request
        fetch(url)
            .then(response => {
                if (response.ok) {
                    return response.text();
                } else {
                    return Promise.reject('Error: ' + response.status);
                }
            })
            .then(data => {
               
                resultDiv.innerHTML = data;
            })
            .catch(error => {
                console.error('Fetch error:', error);
                resultDiv.innerHTML = '<p class="not-found">An error occurred while fetching data.</p>';
            });
    });
});