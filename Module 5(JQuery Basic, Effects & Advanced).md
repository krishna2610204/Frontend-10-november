# 1. What is jQuery?

jQuery is a fast, small, and lightweight JavaScript library. It is used to make JavaScript tasks easier and shorter.

With jQuery, we can do many things more easily, such as:

selecting HTML elements

changing content and styles

handling events

creating animations

sending AJAX requests

jQuery follows the idea of “write less, do more” because it reduces the amount of code needed compared to plain JavaScript.

Example in JavaScript:

document.getElementById("demo").style.color = "red";

Same work in jQuery:

$("#demo").css("color", "red");

In the jQuery example:

$ is used to access jQuery

#demo selects the element with id demo

.css() changes the CSS style


# 2. How to Apply CSS Using JQuery, How to Add Class and Remove Class in Jquery ,JQuery Animation?

jQuery is used to make JavaScript tasks easier, including changing CSS, adding or removing classes, and creating animations.

1. How to apply CSS using jQuery

In jQuery, CSS can be applied by using the .css() method.

Example:

$("#demo").css("color", "red");

In this example:

#demo selects the element with id demo

.css("color", "red") changes the text color to red

We can also apply multiple CSS properties:

$("#demo").css({
  "color": "blue",
  "font-size": "20px",
  "background-color": "yellow"
});
2. How to add class in jQuery

A class can be added by using the .addClass() method.

Example:

$("#demo").addClass("highlight");

This adds the class highlight to the selected element.

3. How to remove class in jQuery

A class can be removed by using the .removeClass() method.

Example:

$("#demo").removeClass("highlight");

This removes the class highlight from the selected element.

4. jQuery animation

jQuery provides the .animate() method to create custom animations.

Example:

$("#box").animate({
  left: "200px",
  opacity: "0.5",
  height: "150px",
  width: "150px"
});

In this example, the selected element moves to the right, becomes smaller in visibility, and changes its height and width.

jQuery also provides some built-in animation methods such as:

.hide()

.show()

.toggle()

.fadeIn()

.fadeOut()

.slideUp()

.slideDown()

# 3. How to create slider with animation?

A slider with animation can be created by using HTML, CSS, and JavaScript or jQuery. A slider is used to show multiple images or content one by one with sliding or fading effects.

In a simple slider:

HTML is used to create the structure

CSS is used to style the slider

JavaScript or jQuery is used to change slides automatically or on button click

Example of a simple image slider with animation
<!DOCTYPE html>
<html>
<head>
  <title>Simple Slider</title>
  <style>
    .slider {
      width: 500px;
      height: 300px;
      margin: auto;
      overflow: hidden;
      position: relative;
      border: 2px solid black;
    }

    .slides {
      display: flex;
      width: 1500px;
      animation: slide 9s infinite;
    }

    .slides img {
      width: 500px;
      height: 300px;
    }

    @keyframes slide {
      0% { transform: translateX(0); }
      33% { transform: translateX(0); }
      38% { transform: translateX(-500px); }
      66% { transform: translateX(-500px); }
      71% { transform: translateX(-1000px); }
      100% { transform: translateX(-1000px); }
    }
  </style>
</head>
<body>

  <div class="slider">
    <div class="slides">
      <img src="image1.jpg" alt="Image 1">
      <img src="image2.jpg" alt="Image 2">
      <img src="image3.jpg" alt="Image 3">
    </div>
  </div>

</body>
</html>
Explanation:

.slider creates the visible slider box

.slides holds all images in one row using display: flex

overflow: hidden hides extra images

@keyframes slide creates the animation effect

transform: translateX() moves the images left side one by one