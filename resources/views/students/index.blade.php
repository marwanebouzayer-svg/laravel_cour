<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Ajouter</button>
</form>

<hr>

<ul>
@foreach($students as $student)
    <li>
        <a href="{{ route('students.show', $student->id) }}">
            {{ $student->name }}
        </a>

        <form action="{{ route('students.destroy', $student->id) }}"
              method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button>Supprimer</button>
        </form>
    </li>
@endforeach
</ul>