<x-layout>
    <h1>Employees</h1>

    <div class="">
        <a class="" href='/create-employee'>New Employee</a>
    </div>

    @forelse ($employees as $e)
        <div class="mt-2">
            <div class="flex gap-3">
                <p>{{ $e->nik }}</p>
                <p>{{ $e->name }}</p>
                <p>{{ $e->gender }}</p>
                <p>{{ $e->email }}</p>
                <p>{{ $e->position }}</p>
                <p>{{ $e->department }}</p>
                <p>{{ $e->salary }}</p>
                <p>{{ $e->status }}</p>
                
                <form action="{{ route('delete.employee', $e) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this employee?')">
                        Delete
                    </button>
                </form>

            </div>

        </div>
    @empty
        <div>
            <p>No employees yet.</p>
        </div>
    @endforelse
</x-layout>
