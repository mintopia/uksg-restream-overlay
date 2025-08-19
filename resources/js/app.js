import './bootstrap';

function updateName(name, data)
{
    let element = document.getElementById(name);
    if (data.name === null) {
        element.style.display = 'none';
    } else {
        element.innerHTML = data.name;
        if (data.pronouns !== null) {
            element.innerHTML += '<span class="pronouns">' + data.pronouns + '</span>';
        }
        element.style.display = 'block';
    }
}

Echo.channel('overlay').listen('OverlayUpdatedEvent', function(data) {
    updateName('host', data.host);
    updateName('comm1', data.comm1);
    updateName('comm2', data.comm2);
});
