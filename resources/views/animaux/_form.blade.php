@csrf
<label for="nom">{{ __('interface.name') }}</label>
<input id="nom" name="nom" value="{{ old('nom', $animal?->nom) }}">
@error('nom') <p>{{ $message }}</p> @enderror

<label for="espece">{{ __('interface.species') }}</label>
<input id="espece" name="espece" value="{{ old('espece', $animal?->espece) }}">
@error('espece') <p>{{ $message }}</p> @enderror

<label for="image">{{ __('interface.photo') }}</label>
<input id="image" name="image" type="file"
       accept="image/jpeg,image/png,image/webp">
@error('image') <p>{{ $message }}</p> @enderror

<button type="submit">{{ __('interface.save') }}</button>
