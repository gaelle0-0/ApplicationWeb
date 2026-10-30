<h1>Modifier un animal</h1>
<form method="post" action="{{ route('animaux.update', $animal) }}">
    @method('PATCH')
    @include('animaux._form')
</form>
