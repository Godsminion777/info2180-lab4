document.addEventListener('DOMContentLoaded', function() {

    // Get the search button by its ID
    const searchButton = document.getElementById('search-btn');

    // Add a click event listener to the button
    searchButton.addEventListener('click', function() {
        
   
        fetch('superheroes.php')
            .then(response => {
               
                if (response.ok) {
                    
                    return response.text();
                } else {
        
                    return Promise.reject('Error: ' + response.status);
                }
            })
            .then(data => {
                
                alert(data);
            })
            .catch(error => {
        
                console.error('Fetch error:', error);
                alert('There was an error fetching the data.');
            });
    });
});