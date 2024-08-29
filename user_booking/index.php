<?php
include('./config.php');
session_start();
if(strlen($_SESSION['id']==0)){
  header('Location: logout.php');
}
else{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Gateway</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://unpkg.com/akar-icons-fonts"></script>
  <link rel="stylesheet" href="./style.css">
</head>
<body>
<!-- partial:index.partial.html -->
<div class="screen flex-center">
  <form action="./payment1.php" class="popup flex p-lg">
    <div class="close-btn pointer flex-center p-sm">
      <i class="ai-cross"></i>
    </div>
    
    <!-- CARD FORM -->
    <div class="flex-fill flex-vertical">
      <div class="header flex-between flex-vertical-center">
        <div class="flex-vertical-center">
          <i class="ai-bitcoin-fill size-xl pr-sm f-main-color"></i>
          <span class="title">
            <strong>AceCoin</strong><span>Pay</span>
          </span>
        </div>
        <div class="timer" data-id="timer">
          <span>0</span><span>5</span>
          <em>:</em>
          <span>0</span><span>0</span>
        </div>
      </div>
      <div class="card-data flex-fill flex-vertical">
        
        <!-- Card Number -->
        <div class="flex-between flex-vertical-center">
          <div class="card-property-title">
            <strong>Card Number</strong>
            <span>Enter 16-digit card number on the card</span>
          </div>
          <div class="f-main-color pointer"><i class="ai-pencil"></i> Edit</div>
        </div>
        
        <!-- Card Field -->
        <div class="flex-between">
          <div class="card-number flex-vertical-center flex-fill">
            <div class="card-number-field flex-vertical-center flex-fill">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px" height="24px"><path fill="#ff9800" d="M32 10A14 14 0 1 0 32 38A14 14 0 1 0 32 10Z"/><path fill="#d50000" d="M16 10A14 14 0 1 0 16 38A14 14 0 1 0 16 10Z"/><path fill="#ff3d00" d="M18,24c0,4.755,2.376,8.95,6,11.48c3.624-2.53,6-6.725,6-11.48s-2.376-8.95-6-11.48 C20.376,15.05,18,19.245,18,24z"/></svg>
              <input class="numbers" type="text" maxlength="4" placeholder="0000" oninput="moveToNext(this, 'card1')" id="card0">
              <input class="numbers" type="text" maxlength="4" placeholder="0000" oninput="moveToNext(this, 'card2')" id="card1">
              <input class="numbers" type="text" maxlength="4" placeholder="0000" oninput="moveToNext(this, 'card3')" id="card2">
              <input class="numbers" type="text" maxlength="4" placeholder="0000" id="card3">
            </div>
            <i class="ai-circle-check-fill size-lg f-main-color"></i>
          </div>
        </div>
        
        <!-- Expiry Date -->
        <div class="flex-between">
          <div class="card-property-title">
            <strong>Expiry Date</strong>
            <span>Enter the expiration date of the card</span>
          </div>
          <div class="card-property-value flex-vertical-center">
            <div class="input-container half-width">
              <input class="numbers" id="mm" type="text" maxlength="2" placeholder="MM" oninput="limitLength(this, 2, 'yy')">
            </div>
            <span class="m-md">/</span>
            <div class="input-container half-width">
              <input class="numbers" id="yy" type="text" maxlength="2" placeholder="YY" oninput="limitLength(this, 2, '')">
            </div>
          </div>
        </div>
        
        <!-- CVC Number -->
        <div class="flex-between">
          <div class="card-property-title">
            <strong>CVC Number</strong>
            <span>Enter card verification code from the back of the card</span>
          </div>
          <div class="card-property-value">
            <div class="input-container">
              <input id="cvc" type="password" maxlength="3" oninput="validateCVC()">
              <i id="cvc_toggler" data-target="cvc" class="ai-eye-open pointer"></i>
            </div>
          </div>
        </div>
        
        <!-- Name -->
        <div class="flex-between">
          <div class="card-property-title">
            <strong>Cardholder Name</strong>
            <span>Enter cardholder's name</span>
          </div>
          <div class="card-property-value">
            <div class="input-container">
              <input id="name" data-bound="name_mock" data-def="Mr. Cardholder" type="text" class="uppercase" placeholder="CARDHOLDER NAME">
              <i class="ai-person"></i>
            </div>
          </div>
        </div>
        
      </div>
      <div class="action flex-center">
        <button type="submit" class="b-main-color pointer">Pay Now</button>
      </div>
    </div>
    
    <!-- SIDEBAR -->
    <div class="sidebar flex-vertical">
      <div></div>
      <div class="purchase-section flex-fill flex-vertical">
        <div class="card-mockup flex-vertical">
          <div class="flex-fill flex-between">
            <i class="ai-bitcoin-fill size-xl f-secondary-color"></i>
            <i class="ai-wifi size-lg f-secondary-color"></i>
          </div>
          <div>
            <div id="name_mock" class="size-md pb-sm uppercase ellipsis">mr. Cardholder</div>
            <div class="size-md pb-md">
              <strong>
                <span class="pr-sm">
                  &#x2022;&#x2022;&#x2022;&#x2022;
                </span>
                <span id="carddigits_mock">0000</span>
              </strong>
            </div>
            <div class="flex-between flex-vertical-center">
              <strong class="size-md">
                <span id="mm_mock">00</span>/<span id="yy_mock">01</span>
              </strong>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px" height="24px"><path fill="#ff9800" d="M32 10A14 14 0 1 0 32 38A14 14 0 1 0 32 10Z"/><path fill="#d50000" d="M16 10A14 14 0 1 0 16 38A14 14 0 1 0 16 10Z"/><path fill="#ff3d00" d="M18,24c0,4.755,2.376,8.95,6,11.48c3.624-2.53,6-6.725,6-11.48s-2.376-8.95-6-11.48 C20.376,15.05,18,19.245,18,24z"/></svg>
            </div>
          </div>
        </div>
        
        <ul class="purchase-props">
          <li class="flex-between">
            <span>Company</span>
            <strong>Hotel</strong>
          </li>
          <li class="flex-between">
            <span>Order number</span>
            <strong>429252965</strong>
          </li>
          <li class="flex-between">
            <span>Product</span>
            <strong>Room Booking</strong>
          </li>
          <li class="flex-between">
            <span>VAT (20%)</span>
            <strong>$100.00</strong>
          </li>
        </ul>
      </div>
      <div class="separation-line"></div>
      <div class="total-section flex-between flex-vertical-center">
        <div class="flex-fill flex-vertical">
          <div class="total-label f-secondary-color">You have to Pay</div>
          <div>
            <strong>549</strong>
            <small>.00<span class="f-secondary-color">RS</span></small>
          </div>
        </div>
        <i class="ai-receipt f-main-color"></i>
      </div>
    </div>
  </form>
</div>
<!-- partial -->
  <script src="./script.js"></script>
</body>
</html>
<?php }?>
