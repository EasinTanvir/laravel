<x-layout>
    <h1>{{ $job['title'] }}</h1>

    <p><strong>Salary:</strong> {{ $job['salary'] }}</p>
    <p><strong>Description:</strong> {{ $job['description'] }}</p>

    <a href="/jobs">← Back to jobs</a>
</x-layout>