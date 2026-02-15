<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>ADD RECEPIES</title>
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="stylesheet" href="CSS/Cstyle.css">
    </head>
    <body>
        <?php include 'navbar.php'; ?>
       <main>
        <div class="container">
              <label >Name</label>
              <input type="text" placeholder="Name of the recepie..">

              <label >Short description</label>
              <textarea placeholder="A 3 line long description.." style="height:200px"></textarea>

              <label >Full description</label>
              <textarea placeholder="A full description.." style="height:200px"></textarea>

              <label >List Of Ingredients</label>
              <textarea placeholder="All the ingredients used for it.." style="height:200px"></textarea>

              <label >Preparation Method</label>
              <textarea placeholder="As the label say.." style="height:200px"></textarea>
          
              <label>Upload an Image</label>
              <input type="file">

              <input type="submit" value="Submit">
          
            </form>
        </div>
       </main> 
    </body>
</html>