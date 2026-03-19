<x-layout>
    <h1>Job List</h1>

    <ul>
        @foreach ($jobs as $job)
            <li>
                <a href="/jobs/{{ $job['id'] }}">
                    {{ $job['title'] }} - {{ $job['salary'] }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>