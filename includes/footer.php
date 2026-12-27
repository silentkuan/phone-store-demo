
<?php $showcategory='footer'; ?>
 
 <div id="bottom">
<footer> 

  <div class="main-content-footer">
    <div class="left box">
      <h2>Phone Store</h2>
      <div class="content-footer">
        <p>A demo shop with made-up products. Not connected with any phone maker.</p>
       
      </div>
    </div>
    <div class="center box">
      <h2>Category</h2>
      <div class="content-footer">
      <?php getPCats($showcategory);?>
      </div>
    </div>

    <div class="center box">
      <h2>Our Product</h2>
      <div class="content-footer">
      <?php getproductrelation($showcategory);?>
              
             
      </div>
    </div>
    
    <div class="right box">
      <h2>Account</h2>
      <div class="content-footer">
      <?php if(!isset($_SESSION['user_id'])){?>
                        <li ><a href="login.php" >Login</a></li>
                        <li ><a href="signup.php" >Sign up</a></li>
                       <?php }
                       else{ ?>
                        <li  ><a href="logout.php" >Log out</a></li>
                      <?php } ?>
      </div>
    </div>
  </div>
  <div class="bottom">
    <center>
      <span class="credit">Created By <a href="#">Group 14</a> </span>
    
    </center>
  </div>

</footer> 
</div>
</html>