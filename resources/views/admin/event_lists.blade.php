@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_event.css'])

<h1 class="eventtitle">Welcome to Admin Panel</h1>
<p class="eventdesc">admin - Event Lists</p>

    <div class="p-3 rounded shadow-sm card-eventlists">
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
                <input type="text" id="searchInput" placeholder="Search...">
                <button id="searchButton" class="search-button">
                    <img src="{{ asset('images_admin/search.png') }}" alt="Search icon" class="search-icon">
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table text-center table-hover table-bordered" id="eventTable">
                <thead class="table-head">
                    <tr>
                        <th>No.</th>
                        <th>Event picture</th>
                        <th>Event Name</th>
                        <th>Location</th>
                        <th>Event Begins</th>
                        <th>Event Ends</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                    <tr>
                        <td>{{ $loop->iteration + ($events->currentPage() - 1) * $events->perPage() }}</td>

                        <!-- Display Image -->
                        <td>
                            @if ($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" alt="Profile" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td class="searchable">{{ $event->name }}</td>
                        <td class="searchable">{{ $event->location }}</td>
                        <td class="searchable"> {{ \Carbon\Carbon::parse($event->start_datetime)->format('D, d M Y, h:i A') }}</td>
                        <td class="searchable"> {{ \Carbon\Carbon::parse($event->end_datetime)->format('d M Y, h:i A') }}</td>
                        <td>
                            <a href="{{ route('event.view', $event) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> view
                            </a>
                            <a href="{{ route('event.edit', $event) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> edit
                            </a>
                            <form action="{{ route('event.delete', $event->id) }}" method="POST" class="d-inline">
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
                        <td colspan="7" class="text-muted">No events found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <button class="add-button">
            <img src="{{ asset('images_admin/addevent.png') }}" alt="add icon" class="add-icon">
            <a href="{{ route('event.register') }}" class="button-link">Add Events</a>
        </button>

    </div>

    <script>
         document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('searchButton').addEventListener('click', function () {
                const searchText = document.getElementById('searchInput').value.trim().toLowerCase();
                const tableRows = document.querySelectorAll('#eventTable tbody tr');
                let found = false;

                // Remove previous highlights
                document.querySelectorAll('.highlight').forEach(element => {
                    element.replaceWith(document.createTextNode(element.innerText)); // Replace highlight span with plain text
                });

                if (searchText === '') {
                    return; // Stop execution if input is empty
                }

                // Loop through table rows
                tableRows.forEach(row => {
                    const cells = row.querySelectorAll('.searchable'); // Only search in specified columns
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

            const showEntries = document.getElementById('showEntries');
            const tableRows = document.querySelectorAll('#eventTable tbody tr');

            function updateTableRows() {
                let selectedValue = showEntries.value;
                let rowsToShow = parseInt(selectedValue) || tableRows.length; // Default to all if "all" is selected

                tableRows.forEach((row, index) => {
                    if (index < rowsToShow || selectedValue === "all") {
                        row.style.display = ""; // Show row
                    } else {
                        row.style.display = "none"; // Hide row
                    }
                });
            }

            // Event listener when dropdown value changes
            showEntries.addEventListener('change', updateTableRows);

            // Run function on page load to apply default selection
            updateTableRows();
        });
    </script>

@endsection
