document.getElementById('searchButton').addEventListener('click', function () {
    const searchText = document.getElementById('searchInput').value.trim().toLowerCase();
    const tableRows = document.querySelectorAll('#eventTable tbody tr');
    let found = false;

    // Remove previous highlights
    document.querySelectorAll('.highlight').forEach(element => {
        element.outerHTML = element.innerText; // Reset text without span
    });

    if (searchText === '') {
        return; // Stop execution if input is empty
    }

    // Loop through table rows
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td'); // Get all table data cells
        let rowContainsText = false;

        cells.forEach(cell => {
            const cellText = cell.textContent.toLowerCase();
            if (cellText.includes(searchText)) {
                rowContainsText = true;

                // Highlight the matching text
                const regex = new RegExp(`(${searchText})`, 'gi');
                cell.innerHTML = cell.textContent.replace(regex, '<span class="highlight">$1</span>');
            }
        });

        if (rowContainsText) {
            found = true;
            row.scrollIntoView({ behavior: 'smooth', block: 'center' }); // Scroll to the row
        }
    });

    if (!found) {
        alert('No matching results found.');
    }
    });
