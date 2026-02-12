<h2>Détail étudiant</h2>
<p>Nom : {{ $student->name }}</p>
<p>Email : {{ $student->email }}</p>
 
<a href="{{ route('students.index') }}">Retour</a>
