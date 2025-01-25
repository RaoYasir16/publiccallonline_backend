@if (!empty($query->data['name']))
    <div><b>Name:</b> {{ $query->data['name'] }}</div>
@endif

@if (!empty($query->data['email']))
    <div><b>Email:</b> {{ $query->data['email'] }}</div>
@endif

@if (!empty($query->data['phone']))
    <div><b>Phone:</b> {{ $query->data['phone'] }}</div>
@endif

@if (!empty($query->category))
    <div><b>Category:</b> {{ $query->category?->name }}</div>
@endif

@if (!empty($query->data['about']))
    <div><b>About:</b> {{ $query->data['about'] }}</div>
@endif

@if (!empty($query->data['whatsapp_number']))
    <div><b>Whatsapp #:</b> {{ $query->data['whatsapp_number'] }}</div>
@endif
