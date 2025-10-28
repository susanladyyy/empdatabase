<x-layout>


<div class="container">
    <h1>Create Employee</h1>

    <form action="{{ route('store.employee') }}" method="POST">
        @csrf
        <input type="text" name="nik" id="nik" placeholder="NIK">
        <input type="text" name="name" id="name" placeholder="Name">
        <input type="email" name="email" id="email" placeholder="Email">
        <button type="submit" class="btn btn-danger btn-sm">
            Create
        </button>
    </form>
</div>

</x-layout>
