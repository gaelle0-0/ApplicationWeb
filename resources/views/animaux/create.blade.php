<h1>Ajouter un animal</h1>
<form method="post" action="{{ route('animaux.store') }}">
    @include('animaux._form', ['animal' => null])
</form>
