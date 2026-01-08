<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hotel Listings</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url("https://images.unsplash.com/photo-1519167758481-83f550bb49b3");
    background-size:cover;
    color:#fff;
    min-height:100vh;
}

h1{
    text-align:center;
    padding:20px;
}

.hotel-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    padding:30px;
}

.hotel-card{
    background:rgba(255,255,255,0.12);
    border-radius:15px;
    overflow:hidden;
    cursor:pointer;
    transition:0.3s;
}

.hotel-card:hover{
    transform:scale(1.05);
    box-shadow:0 0 20px #00e5ff;
}

.hotel-card img{
    width:100%;
    height:170px;
    object-fit:cover;
}

.hotel-card .info{
    padding:15px;
}

.hotel-card h3{
    margin:0;
    color:#00e5ff;
}

.hotel-card p{
    margin:5px 0;
    font-size:14px;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.8);
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:#111;
    padding:20px;
    border-radius:15px;
    width:90%;
    max-width:500px;
}

.modal-content img{
    width:100%;
    border-radius:12px;
}

.close{
    float:right;
    font-size:26px;
    cursor:pointer;
}

.modal-content a{
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    background:#00e676;
    color:#000;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>

<body>

<h1>🏨 Hotels in Jamshedpur</h1>

<div class="hotel-grid" id="hotelGrid"></div>

<!-- MODAL -->
<div class="modal" id="hotelModal">
    <div class="modal-content">
        <span class="close" onclick="closeHotel()">&times;</span>
        <div id="hotelDetails"></div>
    </div>
</div>

<script>
const hotels = [
{
 name:"The Alcor Hotel",
 rating:"⭐ 4.5",
 price:"₹4,500 / night",
 location:"The Alcor Hotel Jamshedpur",
 img:"https://images.unsplash.com/photo-1566073771259-6a8506099945"
},
{
 name:"Ramada Jamshedpur",
 rating:"⭐ 4.6",
 price:"₹5,200 / night",
 location:"Ramada Jamshedpur",
 img:"https://images.unsplash.com/photo-1501117716987-c8e1ecb210c7"
},
{
 name:"Hotel Ganga Regency",
 rating:"⭐ 4.2",
 price:"₹3,200 / night",
 location:"Hotel Ganga Regency Jamshedpur",
 img:"https://images.unsplash.com/photo-1542314831-068cd1dbfeeb"
},
{
 name:"Ginger Hotel",
 rating:"⭐ 4.0",
 price:"₹2,800 / night",
 location:"Ginger Hotel Jamshedpur",
 img:"https://images.unsplash.com/photo-1551882547-ff40c63fe5fa"
}
];

const grid = document.getElementById("hotelGrid");

hotels.forEach(hotel=>{
 grid.innerHTML += `
  <div class="hotel-card" onclick='openHotel(${JSON.stringify(hotel)})'>
    <img src="${hotel.img}">
    <div class="info">
        <h3>${hotel.name}</h3>
        <p>${hotel.rating}</p>
        <p>${hotel.price}</p>
    </div>
  </div>
 `;
});

function openHotel(hotel){
 document.getElementById("hotelModal").style.display="flex";
 document.getElementById("hotelDetails").innerHTML = `
   <img src="${hotel.img}">
   <h2>${hotel.name}</h2>
   <p><b>Rating:</b> ${hotel.rating}</p>
   <p><b>Price:</b> ${hotel.price}</p>

   <iframe width="100%" height="200"
   src="https://www.google.com/maps?q=${encodeURIComponent(hotel.location)}&output=embed">
   </iframe>

   <a target="_blank"
    href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(hotel.location)}">
    📍 View on Map
   </a>
 `;
}

function closeHotel(){
 document.getElementById("hotelModal").style.display="none";
}
</script>

</body>
</html>