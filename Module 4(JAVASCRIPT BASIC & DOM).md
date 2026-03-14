# 1. What is JavaScript?

JavaScript is a programming language used to make web pages interactive and dynamic. It is one of the main technologies of web development along with HTML and CSS.

HTML is used to create the structure of a webpage, CSS is used to design it, and JavaScript is used to add behavior and functionality.

With JavaScript, we can:

show alerts and messages

respond to button clicks

validate forms

change text, images, and styles

create sliders, menus, calculators, and games

update content without reloading the page

JavaScript runs directly in the web browser, and it can also be used on the server side with technologies like Node.js.

Example:

<button onclick="alert('Hello!')">Click Me</button>

In this example, when the user clicks the button, JavaScript shows an alert message.

# 2. What is the use of isNaN function?

The isNaN() function in JavaScript is used to check whether a value is Not-a-Number. It helps us know if a value is a valid number or not.

If the value is not a number, the function returns true.
If the value is a valid number, it returns false.

Syntax:

isNaN(value)

Example:

isNaN("Hello")

This returns true because "Hello" is not a number.

isNaN(25)

This returns false because 25 is a number.

isNaN("123")

This returns false because "123" can be converted into a number.

Use of isNaN():
It is mainly used to validate user input and check whether the entered value is numeric or not.


# 3. What is negative Infinity?

Negative Infinity in JavaScript is a special numeric value that represents a value smaller than any other number. It is written as -Infinity.

It usually appears when a negative number is divided by zero.

Example:

let x = -5 / 0;
console.log(x);

Output:

-Infinity

This means the result is infinitely small in the negative direction.

Uses and meaning of Negative Infinity:

It represents a value less than all finite numbers

It is a special value in JavaScript number system

It can occur in mathematical calculations

Example:

console.log(-Infinity < -1000000);

This gives true, because negative infinity is less than every normal number.


# 4. Which company developed JavaScript?

JavaScript was developed by Netscape Communications Corporation.

It was created in 1995 by Brendan Eich while he was working at Netscape. JavaScript was first developed to make web pages more interactive and dynamic.

At first, JavaScript was called Mocha, then it was renamed to LiveScript, and later it became known as JavaScript.


# 5. What are undeclared and undefined variables?

In JavaScript, undeclared and undefined variables are different from each other.

An undeclared variable is a variable that has been used without being declared with var, let, or const.

Example:

x = 10;
console.log(x);

Here, x is used without declaration, so it is called an undeclared variable.

An undefined variable is a variable that has been declared, but no value has been assigned to it.

Example:

let y;
console.log(y);

Here, y is declared, but it has no value, so its value is undefined.

Main Difference:

Undeclared variable → variable is used without declaration

Undefined variable → variable is declared but no value is assigned


# 6. Write the code for adding new elements dynamically?

In JavaScript, new elements can be added dynamically by using DOM methods such as document.createElement(), innerHTML, and appendChild(). These methods allow us to create and insert new HTML elements into a webpage while it is running.

A common way is:

create a new element

add content to it

append it to an existing element

Example:

<!DOCTYPE html>
<html>
<head>
  <title>Dynamic Element</title>
</head>
<body>
  <div id="container"></div>

  <script>
    let newElement = document.createElement("p");
    newElement.textContent = "This is a new paragraph added dynamically.";
    document.getElementById("container").appendChild(newElement);
  </script>
</body>
</html>

Explanation:

document.createElement("p") creates a new paragraph element

textContent adds text inside the paragraph

appendChild() adds the new element inside the div with id container


# 7. What is the difference between ViewState and SessionState?

ViewState and SessionState are both used to store data in web applications, but they are different in their purpose and scope.

ViewState is used to store the data of a page or control on the client side. It keeps the values of controls after the page is refreshed or posted back. ViewState is mainly used in a single page and is stored in a hidden field in the page itself.

SessionState is used to store user data on the server side. It keeps the data available across multiple pages during a user session. SessionState is useful when we want to store information like username, login details, shopping cart data, and other temporary user data.

Main Differences:

Storage Location

ViewState is stored on the client side

SessionState is stored on the server side

Scope

ViewState works only for one page

SessionState works across multiple pages

Usage

ViewState stores page control values

SessionState stores user-specific session data

Security

ViewState is less secure because it is stored in the page

SessionState is more secure because it is stored on the server


# 8. What is === operator?

The === operator in JavaScript is called the strict equality operator. It is used to compare two values and checks both:

value

data type

It returns true only if both the value and the data type are the same. Otherwise, it returns false.

Example 1:

console.log(5 === 5);

Output: true
Because both values are the same and both are numbers.

Example 2:

console.log(5 === "5");

Output: false
Because the value looks same, but the data types are different. One is a number and the other is a string.

Difference between == and ===:

== compares only values

=== compares both value and data type

Example:

console.log(5 == "5");
console.log(5 === "5");

Output:

true
false


# 9. How can the style/class of an element be changed?

The style or class of an HTML element can be changed by using JavaScript. This is usually done through the DOM (Document Object Model).

To change the style of an element, we use the style property.
To change the class of an element, we use the className property or classList.

Example for changing style:

<p id="demo">Hello World</p>

<script>
  document.getElementById("demo").style.color = "red";
  document.getElementById("demo").style.fontSize = "20px";
</script>

In this example, the text color becomes red and the font size becomes 20px.

Example for changing class:

<p id="demo">Hello World</p>

<script>
  document.getElementById("demo").className = "newClass";
</script>

This changes the class of the paragraph to newClass.

Example using classList:

<p id="demo">Hello World</p>

<script>
  document.getElementById("demo").classList.add("highlight");
</script>

This adds the class highlight to the element.


# 10. How to read and write a file using JavaScript?

In JavaScript, reading and writing files can be done in different ways depending on whether the code runs in the browser or in Node.js.

In the browser, JavaScript can read files selected by the user by using the FileReader object. Browsers do not normally allow direct writing to local files for security reasons.

In Node.js, JavaScript can read and write files by using the fs module.

Reading a file in Node.js:

const fs = require("fs");

fs.readFile("sample.txt", "utf8", function(err, data) {
  if (err) throw err;
  console.log(data);
});

In this example:

fs.readFile() is used to read the file

"sample.txt" is the file name

"utf8" is the text format

data contains the file content

Writing a file in Node.js:

const fs = require("fs");

fs.writeFile("sample.txt", "Hello, this is file writing in JavaScript.", function(err) {
  if (err) throw err;
  console.log("File has been written successfully.");
});

In this example:

fs.writeFile() is used to write data into the file

if the file does not exist, it will be created

if the file already exists, its content will be replaced


# 11. What are all the looping structures in JavaScript?

Looping structures in JavaScript are used to repeat a block of code again and again until a given condition is true or false. They help reduce repeated writing of code.

The main looping structures in JavaScript are:

1. for loop
The for loop is used when we know how many times the code should run.

Example:

for (let i = 1; i <= 5; i++) {
  console.log(i);
}

2. while loop
The while loop is used when the number of repetitions is not fixed. It runs as long as the condition is true.

Example:

let i = 1;
while (i <= 5) {
  console.log(i);
  i++;
}

3. do...while loop
The do...while loop runs the code at least one time, and then checks the condition.

Example:

let i = 1;
do {
  console.log(i);
  i++;
} while (i <= 5);

4. for...in loop
The for...in loop is used to loop through the properties of an object.

Example:

let student = { name: "Krishna", age: 20 };

for (let key in student) {
  console.log(key, student[key]);
}

5. for...of loop
The for...of loop is used to loop through values of iterable objects like arrays and strings.

Example:

let colors = ["red", "blue", "green"];

for (let color of colors) {
  console.log(color);
}


# 12. How can you convert the string of any base to an integer in JavaScript?

In JavaScript, a string of any base can be converted into an integer by using the parseInt() function. This function takes two arguments:

the string to convert

the base (also called radix)

Syntax:

parseInt(string, base)

Here, the base tells JavaScript which number system the string belongs to, such as:

2 for binary

8 for octal

10 for decimal

16 for hexadecimal

Example 1: Binary to integer

let num1 = parseInt("1010", 2);
console.log(num1);

Output: 10

Example 2: Octal to integer

let num2 = parseInt("17", 8);
console.log(num2);

Output: 15

Example 3: Hexadecimal to integer

let num3 = parseInt("1A", 16);
console.log(num3);

Output: 26


# 13. What is the function of the delete operator?

The delete operator in JavaScript is used to remove a property from an object. After deleting, that property no longer exists in the object.

It does not delete variables or functions declared with var, let, or const in normal use. It is mainly used with object properties and array elements.

Example with object:

let student = {
  name: "Krishna",
  age: 20
};

delete student.age;

console.log(student);

Output:

{ name: "Krishna" }

In this example, the age property is removed from the student object.

Example with array:

let arr = [10, 20, 30];
delete arr[1];

console.log(arr);

Here, the second element is deleted, but the array length remains the same. The deleted position becomes empty.


# 14. What are all the types of Pop up boxes available in JavaScript?

In JavaScript, pop-up boxes are small dialog boxes used to display messages or take input from the user. There are three main types of pop-up boxes in JavaScript:

1. alert() box
The alert() box is used to show a message to the user. It has only one button, which is OK.

Example:

alert("Welcome to JavaScript!");

2. confirm() box
The confirm() box is used when the user must choose between OK and Cancel. It returns true if the user clicks OK and false if the user clicks Cancel.

Example:

confirm("Are you sure you want to continue?");

3. prompt() box
The prompt() box is used to take input from the user. It shows a text box along with OK and Cancel buttons.

Example:

prompt("Enter your name:");


# 15. What is the use of Void (0)?

In JavaScript, void(0) is used to evaluate an expression and return undefined. It means the expression will not produce any useful value.

The word void is an operator in JavaScript. When we write void(0), it simply returns undefined.

It is often used in hyperlinks when we want to prevent the browser from going to another page.

Example:

<a href="javascript:void(0);">Click Here</a>

In this example:

clicking the link does not open a new page

it performs no action by default

Why 0 is used?
The value 0 is just an expression. We can also write void(1) or void("hello"), but void(0) is commonly used because it is simple and clear.


# 16. How can a page be forced to load another page in JavaScript?

In JavaScript, a page can be forced to load another page by using the window.location object. It is used to redirect the browser from the current page to a new page or website.

The most common way is to use:

window.location.href

window.location.assign()

window.location.replace()

Example using href:

window.location.href = "https://example.com";

This will open the given page in the same browser tab.

Example using assign():

window.location.assign("https://example.com");

This also loads another page, and the user can come back using the back button.

Example using replace():

window.location.replace("https://example.com");

This loads another page, but the current page is replaced, so the user cannot return to it using the back button.


# 17. What are the disadvantages of using innerHTML in JavaScript?

The innerHTML property in JavaScript is used to read or change the HTML content inside an element. Although it is easy to use, it has some disadvantages.

Disadvantages of innerHTML:

Security risk
If untrusted user data is inserted using innerHTML, it can lead to security problems like XSS (Cross-Site Scripting).

Replaces existing content
When we set innerHTML, it replaces all the existing content inside that element.

Removes event handlers
If content is replaced using innerHTML, event handlers attached to old elements may be lost.

Slower performance
It can be slower than methods like createElement() and appendChild() because the browser has to parse the HTML again.

Less control
It is not the best choice when we want to add or update specific elements one by one.

Example:

document.getElementById("demo").innerHTML = "<p>Hello</p>";

This works, but it replaces everything inside the element with new HTML.
