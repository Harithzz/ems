@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_organizer.css', 'resources/js/app.js'])

<h1 class="org-headline">Welcome to Admin Panel</h1>
<p class="org-desc">admin - Organizer Lists</p>

<div class="table-container">
    <div class="p-3 rounded shadow-sm organizer-card">
        <div class="buttons-above">
            <!-- Show entry drop down button -->
            <div class="entries-container">
                <label for="showEntries" style ="margin-right: 5px;">Show entries:</label>
                <select id="showEntries">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="all">All</option>
                </select>
            </div>

            <!-- Search Bar and Button -->
            <div class="searchbar">
                <input class="searchbar-bar" type="text" id="searchInput" placeholder="  Search...">
                <button id="searchButton" class="search-button">
                    <img src="{{ asset('images_admin/search.png') }}" alt="Search icon" class="search-icon">
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table text-center table-hover table-bordered">
                <thead class="table-head">
                    <tr>
                        <th>No.</th>
                        <th>Picture</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Jabatan</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($organizers as $organizer)
                    <tr>
                        <td>{{ $loop->iteration + ($organizers->currentPage() - 1) * $organizers->perPage() }}</td>

                        <!-- Display Image -->
                        <td>
                            @if ($organizer->image)
                                <img src="{{ asset('storage/' . $organizer->image) }}" alt="Profile" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td class="searchable">{{ $organizer->name }}</td>
                        <td class="searchable">{{ $organizer->username }}</td>
                        <td class="searchable">{{ $organizer->jabatan }}</td>

                        <td>
                            <a href="{{ route('organizer.view', $organizer) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> view
                            </a>
                            <a href="{{ route('organizer.edit', $organizer) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> edit
                            </a>
                            <form action="{{ route('organizer.delete', $organizer->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-muted">No organizers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        <!-- Pagination -->
        <div class="mt-3 d-flex justify-content-center">
            {{ $organizers->links() }}
        </div>

        <button class="add-button">
            <img src="{{ asset('images_admin/addevent.png') }}" alt="add icon" class="add-icon">
            <a href="{{ route('organizer.register') }}" class="button-link">Add Organizer</a>
        </button>

    </div>
</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {

    const showEntriesDropdown = document.getElementById('showEntries');
    const tableRows = document.querySelectorAll('tbody tr');

    // Function to handle showing/hiding rows
    function handleShowEntries() {
        const selectedValue = showEntriesDropdown.value; // Get the selected value from the dropdown
        let rowsToShow = selectedValue === 'all' ? tableRows.length : parseInt(selectedValue, 10);

        // Loop through all rows and hide/show based on the selected value
        tableRows.forEach((row, index) => {
            if (index < rowsToShow) {
                row.style.display = ''; // Show the row
            } else {
                row.style.display = 'none'; // Hide the row
            }
        });
    }

    // Trigger the change event on page load
    handleShowEntries(); // Call the function to apply the initial filter
    showEntriesDropdown.addEventListener('change', handleShowEntries); // Add event listener for changes

    document.getElementById('searchButton').addEventListener('click', function () {
        const searchText = document.getElementById('searchInput').value.trim().toLowerCase();
        const tableRows = document.querySelectorAll('tbody tr');
        let found = false;

        // Reset previous highlights
        document.querySelectorAll('.highlight').forEach(element => {
            element.outerHTML = element.innerText; // Remove highlight and restore original text
        });

        if (searchText === '') {
            return; // Stop execution if input is empty
        }

        // Loop through table rows
        tableRows.forEach(row => {
            const cells = row.querySelectorAll('.searchable'); // Target only searchable columns
            let rowContainsText = false;

            cells.forEach(cell => {
                const cellText = cell.textContent.toLowerCase();
                if (cellText.includes(searchText)) {
                    rowContainsText = true;

                    // Highlight matching text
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
});

</script>

@endsection
