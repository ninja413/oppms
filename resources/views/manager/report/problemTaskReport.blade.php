@extends('manager.layout')

@section('content')
<div class="container">
    <h2>Problem Task Report of {{ $plantation->plantation_name }}</h2>
    <p>Time Range: {{ $startDate }} to {{ $endDate }}</p>

    <hr>
    <br>
    <!-- Add pie chart for task categories -->
    <div class="my-4" style="max-width: 400px; height: 300px;">
        <h3>Tasks by Category</h3>
        <canvas id="problemTaskByCategory"></canvas>
    </div>
    <br><br>
    <!-- Display total number of tasks by category -->
    <p>Total Number of Tasks by Category:</p>
    <ul>
        @foreach($groupedTasksByCategory as $category => $count)
            <li>{{ $category }}: {{ $count }}</li>
        @endforeach
    </ul>
    <br>
    <hr>
    <br>

    <!-- Add pie chart for task importance -->
    <div class="my-4" style="max-width: 400px; height: 300px;">
        <h3>Tasks by Importance</h3>
        <canvas id="problemTaskByImportance"></canvas>
    </div>
    <br><br>
    <!-- Display total number of tasks by importance -->
    <p>Total Number of Tasks by Importance:</p>
    <ul>
        @foreach($groupedTasksByImportance as $importance => $count)
            <li>{{ $importance }}: {{ $count }}</li>
        @endforeach
    </ul>
    <br>
    <hr>
    <br>

    <!-- Calculate and display total money used -->
    @php
        $totalMoneyUsed = $problemTasks->sum('money_used');
    @endphp
    <p>Total Money Used: ${{ $totalMoneyUsed }}</p>

    @if(count($problemTasks) > 0)
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Start Date</th>
                    <th>Important</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Money Used</th>
                    <th>Assigned To</th>
                </tr>
            </thead>
            <tbody>
                @foreach($problemTasks as $task)
                <tr>
                    <td>{{ $task->start_date->format('Y-m-d') }}</td>
                    <td>{{ $task->important }}</td>
                    <td>{{ $task->problemCategory ? $task->problemCategory->name : 'N/A' }}</td>
                    <td>{{ $task->name }}</td>
                    <td>{{ $task->money_used }}</td>
                    <td>
                        @if($task->workers->isEmpty())
                            N/A
                        @else
                            @foreach($task->workers as $worker)
                                {{ $worker->name }}
                                @if(!$loop->last), @endif
                            @endforeach
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p>No problem tasks found within the specified date range.</p>
    @endif
</div>

<!-- JavaScript code for rendering pie charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Colors for the categories chart
    const categoryColors = [
        'rgba(255, 99, 132, 0.6)',
        'rgba(54, 162, 235, 0.6)',
        'rgba(255, 206, 86, 0.6)',
        'rgba(75, 192, 192, 0.6)',
        'rgba(153, 102, 255, 0.6)',
        'rgba(255, 159, 64, 0.6)',
    ];

    // Colors for the importance chart
    const importanceColors = [
        'rgba(22, 160, 133, 0.6)',
        'rgba(211, 84, 0, 0.6)',
        'rgba(41, 128, 185, 0.6)',
    ];

    // Chart for Problem Tasks by Category
    new Chart(document.getElementById('problemTaskByCategory').getContext('2d'), {
        type: 'pie',
        data: {
            labels: @json($groupedTasksByCategory->keys()),
            datasets: [{
                label: 'Problem Tasks by Category',
                data: @json($groupedTasksByCategory->values()),
                backgroundColor: categoryColors,
                borderColor: categoryColors.map(color => color.replace('0.6', '1')),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // This ensures the chart respects the container's size
            legend: { position: 'top' },
            title: { display: true, text: 'Problem Tasks by Category' },
        }
    });

    // Chart for Problem Tasks by Importance
    new Chart(document.getElementById('problemTaskByImportance').getContext('2d'), {
        type: 'pie',
        data: {
            labels: @json($groupedTasksByImportance->keys()),
            datasets: [{
                label: 'Problem Tasks by Importance',
                data: @json($groupedTasksByImportance->values()),
                backgroundColor: importanceColors,
                borderColor: importanceColors.map(color => color.replace('0.6', '1')),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // This ensures the chart respects the container's size
            legend: { position: 'top' },
            title: { display: true, text: 'Problem Tasks by Importance' },
        }
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Handle click event of the button
        document.getElementById('generatePdfBtn').addEventListener('click', function () {
            // Send AJAX request to generate the PDF report
            generatePdfReport();
        });
    
        // Function to generate PDF report
        function generatePdfReport() {
            // Send AJAX request to the server
            // You can use any library for AJAX, like Axios or jQuery.ajax
            // Here's a simple example using Fetch API
            fetch('/generate-pdf-report', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if CSRF protection is enabled
                },
                body: JSON.stringify({
                    plantation_id: '{{ $plantation->id }}',
                    start_date: '{{ $startDate }}',
                    end_date: '{{ $endDate }}',
                }),
            })
            .then(response => response.blob()) // Convert response to Blob
            .then(blob => {
                // Create a URL for the Blob object
                const url = window.URL.createObjectURL(blob);
                // Open the URL in a new tab to download the PDF
                window.open(url);
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    });
    </script>
@endsection
