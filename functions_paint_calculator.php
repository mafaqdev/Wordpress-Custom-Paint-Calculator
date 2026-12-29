function paint_price_calculator_shortcode() {

    ob_start(); ?>

<style>
	
.box {
  width: 40%;
  margin: 0 auto;
  background: rgba(255,255,255,0.2);
  padding: 35px;
  border: 2px solid #fff;
  border-radius: 20px/50px;
  background-clip: padding-box;
  text-align: center;
}
.overlay {
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.7);
  transition: opacity 500ms;
  visibility: hidden;
  opacity: 0;
}
.overlay:target {
  visibility: visible;
  opacity: 1;
}
.popup {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100%;
  padding: 20px;
  background: #fff;
  border-radius: 5px;
  position: relative;
  transition: all 0.3s ease-in-out;
}

.popup .close {
  position: absolute;
  top: 20px;
  right: 30px;
  transition: all 200ms;
  font-size: 30px;
  font-weight: bold;
  text-decoration: none;
  color: #333;
}
.popup .close:hover {
  color: #06D85F;
}
.popup .content {
  overflow: auto;
}

@media screen and (max-width: 700px){
  .box{
    width: 70%;
  }
}
</style>
<div id="paintcalculator" class="overlay">
	<div class="popup">
	<div id="paint-calculator" class="paint-calculator-wrapper">
    <h4 class="pcw-subtitle">Paint Calculator</h4>
    <h2 class="pcw-title">How much paint do you need?</h2>
    <div class="pcw-calcSection">
        <h5>What are you painting? <small>(You can select more than one.)</small></h5>
        <button class="button paint-items" value="Wall">Wall</button>
        <button class="button paint-items" value="Room">Room</button>
        <button class="button paint-items" value="Ceiling">Ceiling</button>
        <button class="button paint-items" value="Trimmings">Trimmings</button>
    </div>
    <div class="pcw-calcSection">
        <h5>What are the dimensions of the area you're painting in metres?</h5>
        <input class="sizing length" placeholder="Length">
        <input class="sizing height" placeholder="Height">
        <input class="sizing width d-none" placeholder="Width">
    </div>
    <div class="pcw-calcSection doors_wrapper d-none button-group">
        <h5>How many doors are in the room/wall? <small>(Standard door size 800 x 2000 mm)</small></h5>
        <div class="buttons">
            <button class="button doors" value="None">0</button>
            <button class="button doors" value="1">1</button>
            <button class="button doors" value="2">2</button>
            <button class="button doors" value="3">3</button>
            <button class="button doors" value="4">4</button>
            <button class="button doors" value="5">5</button>
        </div>
    </div>
    <div class="pcw-calcSection window_wrapper d-none button-group">
        <h5>How many windows are in the room/wall?</h5>
        <div class="buttons">
            <button class="button windows" value="None">0</button>
            <button class="button windows" value="1">1</button>
            <button class="button windows" value="2">2</button>
            <button class="button windows" value="3">3</button>
            <button class="button windows" value="4">4</button>
            <button class="button windows" value="5">5</button>
        </div>
    </div>
    <div class="pcw-output">
        <div class="pcw-calcTotalsSection">
            <span>You'll need to cover</span>
            <div class="pcwo-val">
                <h3 class="squarem">0</h3>&nbsp;
                <small>m<sup>2</sup></small>
            </div>
        </div>
        <div class="pcw-calcTotalsSection">
            <span>You'll need</span>
            <div class="pcwo-val">
                <h3 class="tins">0</h3>&nbsp;
                <small>L of Paint</small>
            </div>
        </div>
    </div>
	<a class="close" title="Close (Esc)" type="button" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></a>
</div>
	</div>
</div>
    <?php
    return ob_get_clean();
}
add_shortcode('paint_price_calculator', 'paint_price_calculator_shortcode');
