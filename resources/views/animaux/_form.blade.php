@csrf
<label for="nom">Nom</label>
<input id="nom" name="nom" value="{{ old('nom', $animal?->nom) }}">
@error('nom') <p>{{ $message }}</p> @enderror

<label for="espece">Espèce</label>
<input id="espece" name="espece" value="{{ old('espece', $animal?->espece) }}">
@error('espece') <p>{{ $message }}</p> @enderror

<label for="image">Photo de l'animal</label>
<input id="image" name="image" type="file"
       accept="image/jpeg,image/png,image/webp">
@error('image') <p>{{ $message }}</p> @enderror

<button type="submit">Enregistrer</button>
