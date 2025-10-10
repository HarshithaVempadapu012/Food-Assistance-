function initMap() {
    const defaultCenter = { lat: 37.7749, lng: -122.4194 }; // Default: San Francisco
    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 10,
        center: foodLocations.length > 0 ? { lat: parseFloat(foodLocations[0].latitude), lng: parseFloat(foodLocations[0].longitude) } : defaultCenter,
    });

    foodLocations.forEach(food => {
        const marker = new google.maps.Marker({
            position: { lat: parseFloat(food.latitude), lng: parseFloat(food.longitude) },
            map: map,
            title: `${food.food_type} - ${food.quantity}kg`,
            icon: {
                url: food.status === 'available' ? 'http://maps.google.com/mapfiles/ms/icons/yellow-dot.png' : 'http://maps.google.com/mapfiles/ms/icons/green-dot.png',
            },
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `
                <h3>${food.food_type}</h3>
                <p>Quantity: ${food.quantity}kg</p>
                <p>Location: ${food.location}</p>
                <p>Status: ${food.status.charAt(0).toUpperCase() + food.status.slice(1)}</p>
                <p>Uploaded by: ${food.username}</p>
            `,
        });

        marker.addListener("click", () => {
            infoWindow.open(map, marker);
        });
    });
}

// Rest of the script.js remains unchanged