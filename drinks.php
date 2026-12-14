<html>
<head>
<meta charset="UTF-8" />
<title></title>
<style>
  body, html {
    margin: 0; padding: 0;
    height: 100vh; width: 100vw;
    overflow-x: hidden;
    font-family: Arial, sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: background 1s ease-in-out;
  }

nav {
  width: 100%;
  height: 60px;
  background: rgba(0,0,0,0.4);
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 1.2rem;
  font-weight: bold;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  position: sticky;
  top: 0;
  z-index: 20;
  backdrop-filter: blur(6px);
}

.nav-logo {
  height: 55px; /* adjust size */
  width: auto;
  margin-right: 15px;
}

nav ul {
  display: flex;
  gap: 3rem;
  list-style: none;
  margin: 0;
  padding: 0;
  flex: 1;
  justify-content: center; /* keep menu centered */
}

nav ul li { cursor: pointer; padding: 8px 10px; border-bottom: 3px solid transparent; transition: border-color 0.3s, color 0.3s; }

nav ul li.active { border-bottom: 3px solid white; color: #ffebc7; }

.nav-arrows {
  position: absolute;
  right: 20px;
  display: flex;
  gap: 15px;
}

.arrow {
  font-size: 2rem;
  color: black;
  background: rgba(255,255,255,0.6);
  border-radius: 8px;
  padding: 5px 10px;
  cursor: pointer;
  transition: background 0.3s;
}
.arrow:hover {
  background: #ff914d;
}

  .carousel {
    margin-top: 60px;
    width: 90vw;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 2vw;
    align-items: flex-end;
    height: 48vh; /* 👈 slightly taller carousel */
    position: relative;
    padding-top: 15px;
  }
  .drink {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    cursor: default;
    user-select: none;
    transition: box-shadow 0.4s ease;
    position: relative;
  }
  .drink img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .boxes {
    position: fixed;
    bottom: 8px;
    width: 90vw;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 2vw;
    height: 24vh; /* 👈 shorter boxes */
    box-sizing: border-box;
    background: transparent;
    padding-bottom: 10px;
  }
  .box {
    perspective: 900px;
  }
  .box-inner {
    width: 100%;
    height: 100%;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 22px -8px #8cdfdf90;
    transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    transform-style: preserve-3d;
    position: relative;
  }
  .box:hover .box-inner {
    transform: rotateY(180deg);
  }
  .box-front, .box-back {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1vw;
    box-sizing: border-box;
  }
  .box-front {
    background: white;
    color: #1e4252;
  }
  .box-back {
    background: #d7f8ee;
    color: #314c40;
    transform: rotateY(180deg);
  }
  .box-front img {
    width: 65px;
    margin-bottom: 1vh;
    border-radius: 8px;
    box-shadow: 0 2px 7px #ade;
  }
  .box-front .name {
    font-weight: bold;
    margin-bottom: 0.5vh;
    font-size: 1rem;
  }
  .box-front .rating {
    color: #ffad3b;
    margin-bottom: 0.5vh;
  }
  .box-front .price {
    color: #46b78d;
    font-size: 0.95rem;
  }
  .box-back button {
    background: #35b8be;
    border: none;
    color: white;
    padding: 0.55rem 1.1rem;
    border-radius: 7px;
    cursor: pointer;
    font-size: 0.9rem;
    margin-bottom: 1vh;
  }
  .box-back .quantity {
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }
  .box-back input {
    width: 45px;
    padding: 0.3rem;
    font-size: 0.9rem;
    border-radius: 5px;
    border: 1px solid #9cc;
    text-align: center;
  }
</style>
</head>
<body>
  <nav>
  <img src="drinkLogo.png" class="nav-logo">
  <ul id="navList"> </ul>
  <span class="arrow left">&#8592;</span> &nbsp;&nbsp;
  <span class="arrow right">&#8594;</span> &nbsp;
  </nav>
  <div class="carousel" id="carousel"></div>
  <div class="boxes" id="boxes"></div>

<script>
const categories = [
  { name:"Fresh Juices", bg:"linear-gradient(135deg,#e0f7fa,#80deea)", drinks:[
    {name:"Mosambi Juice", img:"mosambij.png", price:50, rating:4.3},
    {name:"Pineapple Juice", img:"pinej.png", price:60, rating:4.5},
    {name:"Orange Juice", img:"orangej.png", price:55, rating:4.1},
    {name:"Guava Juice", img:"guavaj.png", price:65, rating:4.6},
    {name:"Pomogranate Juice", img:"pomj.png", price:70, rating:4.2},
    {name:"Apple Juice", img:"applej.png", price:75, rating:4.4},
    {name:"Mango Juice", img:"mangoj.png", price:80, rating:4.5},
    {name:"Mixed Fruit Juice", img:"mixedj.png", price:68, rating:4.0}
  ]},
  { name:"Shakes", bg:"linear-gradient(135deg,#f3e5f5,#ce93d8)", drinks:[
    {name:"Banana Shake", img:"bananashake.png", price:80, rating:4.6},
    {name:"Mango Shake", img:"mangoshake.png", price:90, rating:4.8},
    {name:"Papaya Shake", img:"papayashake.png", price:85, rating:4.4},
    {name:"Chocolate Shake", img:"chocoshake.png", price:100, rating:4.7},
    {name:"Oreo Shake", img:"oreoshake.png", price:95, rating:4.3},
    {name:"Kesar Badam Shake", img:"kesarshake.png", price:92, rating:4.5}
  ]},
  { name:"Lassi", bg:"linear-gradient(135deg,#fff3e0,#ffcc80)", drinks:[
    {name:"Sweet Lassi", img:"sweetlassi.png", price:60, rating:4.7},
    {name:"Salted Lassi", img:"saltedlassi.png", price:55, rating:4.2},
    {name:"Mango Lassi", img:"mlassi.png", price:65, rating:4.4},
    {name:"Rose Lassi", img:"roselassi.png", price:70, rating:4.6},
    {name:"Dry Fruit Lassi", img:"dryflassi.png", price:85, rating:4.8}
  ]},
  { name:"Coolers", bg:"linear-gradient(135deg,#e8f5e9,#a5d6a7)", drinks:[
    {name:"Coconut water", img:"coco.png", price:60, rating:4.5},
    {name:"Lemon water", img:"limewater.png", price:55, rating:4.2},
    {name:"Orange Cooler", img:"orangec.png", price:70, rating:4.6},
    {name:"Watermelon Cooler", img:"watermelon.png", price:65, rating:4.3},
    {name:"Kiwi Cooler", img:"kiwic.png", price:75, rating:4.4},
    {name:"Mint Cooler", img:"mintc.png", price:68, rating:4.1}
  ]}
];

const carousel = document.getElementById('carousel');
const boxes = document.getElementById('boxes');
const nav = document.getElementById('navList');
const left = document.querySelector('.arrow.left');
const right = document.querySelector('.arrow.right');
let drinks = categories.flatMap(c => c.drinks.map(d => ({...d, category: c.name})));
let start = 0, visible = 5, zigzag = true;

// Smooth offsets for animation
const currentOffsets = Array(visible).fill(0);
const targetOffsets = Array(visible).fill(0);

// Navbar
categories.forEach(c => {
  let li = document.createElement('li');
  li.textContent = c.name;
  li.onclick = () => { start = drinks.findIndex(d=>d.category===c.name); zigzag=true; render(); };
  nav.appendChild(li);
});

// Stars
const stars = r => Array.from({length:5},(_,i)=>i<Math.floor(r)?'<i class="fas fa-star"></i>':(i<r?'<i class="fas fa-star-half-alt"></i>':'<i class="far fa-star"></i>')).join('');

// Animate positions smoothly
function animateZigzag(elements){
  let moving = false;
  elements.forEach((el,i)=>{
    let diff = targetOffsets[i]-currentOffsets[i];
    if(Math.abs(diff)>0.3){
      currentOffsets[i]+=diff*0.15;
      el.style.transform=`translateY(${currentOffsets[i]}px) scale(${targetOffsets[i]<0?1.1:1})`;
      el.style.zIndex = targetOffsets[i]<0?2:1;
      moving=true;
    }
  });
  if(moving) requestAnimationFrame(()=>animateZigzag(elements));
}
// Render
function render(){
  carousel.innerHTML = boxes.innerHTML = '';
  for(let i=0;i<visible;i++){
    let d=drinks[(start+i)%drinks.length];
    targetOffsets[i] = ((i%2===0)===zigzag?-40:40);

    // Carousel
    let div=document.createElement('div');
    div.className='drink';
    div.innerHTML=`<img src="${d.img}" alt="${d.name}">`;
    carousel.appendChild(div);

    // Box
    let box=document.createElement('div');
    box.className='box';
    box.innerHTML=`
      <div class="box-inner">
        <div class="box-front">
          <img src="${d.img}" alt="${d.name}">
          <div class="name">${d.name}</div>
          <div class="rating">${stars(d.rating)}</div>
          <div class="price">&#8377;${d.price}</div>
        </div>
        <div class="box-back">
          <button>Add to cart</button>
          <div class="quantity"><label>Qty</label><input type="number" min="1" max="10" value="1"/></div>
        </div>
      </div>`;
    boxes.appendChild(box);

    let btn = box.querySelector('button');
    let qty = box.querySelector('input');
    btn.onclick = ()=>{ alert(`${parseInt(qty.value)||1} ${d.name}(s) added to cart!`); qty.value=1; 
     };const data = {
  name: d.name,
  price: d.price,
  img: qty.value   // example field
};

fetch('drink.php', {
  method: 'POST',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify(data)
})
.then(res => res.json())
.then(response => {
  if(response.success) {
    alert('Added to cart successfully!');
  } else {
    alert('Error: ' + response.message);
  }
});

  }

  animateZigzag(Array.from(carousel.children));
  Array.from(carousel.children).forEach(c=>c.style.boxShadow="0 2px 5px rgba(0,0,0,0.3)");

  let cat = drinks[start].category;
  document.body.style.background = categories.find(c=>c.name===cat).bg;
  Array.from(nav.children).forEach(li=>li.classList.toggle('active',li.textContent===cat));
}

// Arrow navigation
left.onclick = ()=>{ start=(start-1+drinks.length)%drinks.length; zigzag=!zigzag; render(); };
right.onclick = ()=>{ start=(start+1)%drinks.length; zigzag=!zigzag; render(); };

render();
</script>


</body>
</html>
