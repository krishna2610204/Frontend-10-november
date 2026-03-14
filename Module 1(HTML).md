# 1. Are the HTML tags and elements the same thing?

HTML Tags and HTML Elements

HTML tags and HTML elements are related, but they are not exactly the same.

An HTML tag is the part written inside angle brackets, such as <p>, <h1>, or <img>. Tags are used to mark the beginning or end of an HTML component.

An HTML element is the complete structure that includes the opening tag, the content, and the closing tag. For example, in <p>This is a paragraph</p>, <p> is the opening tag, </p> is the closing tag, and the whole line is called an HTML element.

In some cases, certain elements do not have closing tags, such as <br> and <img>. These are called empty or void elements.

Therefore, HTML tags and HTML elements are not the same thing. A tag is only a part of an element, while an element is the complete HTML structure.

Example:

<h1>Welcome</h1>

In this example:

<h1> is the opening tag

</h1> is the closing tag

<h1>Welcome</h1> is the HTML element


# 2. What are tags and attributes in HTML?

Tags and Attributes in HTML

HTML tags and attributes are important parts of HTML used to create and manage web pages.

HTML Tags:
HTML tags are special keywords written inside angle brackets < >. They are used to define the structure and content of a web page. Most HTML tags have an opening tag and a closing tag.

Example:

<p>This is a paragraph</p>

In this example:

<p> is the opening tag

</p> is the closing tag

Some common HTML tags are:

<h1> for heading

<p> for paragraph

<img> for image

<a> for link

HTML Attributes:
HTML attributes provide extra information about HTML elements. They are always written inside the opening tag.

Example:

<a href="https://example.com">Visit Website</a>

In this example:

href is an attribute

"https://example.com" is the value of the attribute

Some common HTML attributes are:

href → used in links

src → used in images

alt → alternative text for images

class → used for styling

id → used to identify an element

Example with tag and attribute:

<img src="image.jpg" alt="Sample Image">

Here:

<img> is the tag

src and alt are attributes


# 3. What are void elements in HTML?

Void Elements in HTML

Void elements in HTML are those elements that do not have a closing tag and cannot contain any content inside them. These elements are also called empty elements because they do not wrap any text or other HTML elements.

In normal HTML elements, we use an opening tag, content, and a closing tag. But in void elements, only a single tag is used.

Examples of void elements:

<br> – used to insert a line break

<hr> – used to create a horizontal line

<img> – used to display an image

<input> – used to create an input field

<meta> – used to provide metadata

<link> – used to link external files like CSS

Example:

<br>
<img src="photo.jpg" alt="My Photo">
<input type="text" placeholder="Enter your name">

In the above examples, these elements do not need closing tags like </br> or </img>.

Important Point:
Void elements must not have any content inside them.


# 4. What are HTML Entities?

HTML entities are special codes used in HTML to display reserved characters and symbols that cannot be typed directly in the normal way on a web page.

Some characters have special meaning in HTML. For example, the less than sign < and greater than sign > are used for tags. If we want to display these characters as text on the webpage, we use HTML entities.

HTML entities usually begin with & and end with ;.

Examples of HTML entities:

&lt; → displays <

&gt; → displays >

&amp; → displays &

&nbsp; → gives a non-breaking space

&copy; → displays ©

Example:

<p>5 &lt; 10</p>
<p>Tom &amp; Jerry</p>
<p>&copy; 2026 My Website</p>

Output:

5 < 10

Tom & Jerry

© 2026 My Website


# 5. What are different types of lists in HTML?

HTML provides different types of lists to display items in an organized way. Lists are used to group related information on a webpage.

There are three main types of lists in HTML:

1. Ordered List
An ordered list is used when the items need to be shown in a specific order. It displays items with numbers, letters, or Roman numerals.
The <ol> tag is used to create an ordered list, and <li> is used for list items.

Example:

<ol>
  <li>Wake up</li>
  <li>Get ready</li>
  <li>Go to college</li>
</ol>

2. Unordered List
An unordered list is used when the order of items is not important. It displays items with bullets.
The <ul> tag is used to create an unordered list, and <li> is used for list items.

Example:

<ul>
  <li>Apple</li>
  <li>Banana</li>
  <li>Mango</li>
</ul>

3. Description List
A description list is used to show terms and their descriptions.
The <dl> tag is used for the list, <dt> for the term, and <dd> for the description.

Example:

<dl>
  <dt>HTML</dt>
  <dd>HyperText Markup Language</dd>
  <dt>CSS</dt>
  <dd>Cascading Style Sheets</dd>
</dl>


# 6. What is the ‘class’ attribute in HTML?

The class attribute in HTML is used to give a name to an element so that it can be styled with CSS or selected with JavaScript.

It helps in grouping multiple HTML elements under the same name. Elements that have the same class name can be given the same style or behavior.

Syntax:

<tag class="classname">Content</tag>

Example:

<p class="text">This is a paragraph.</p>
<h1 class="text">This is a heading.</h1>

In the above example, both the paragraph and heading have the same class name text. This means we can apply the same CSS style to both elements.

Example with CSS:

<style>
  .text {
    color: blue;
    font-size: 20px;
  }
</style>

<p class="text">Hello</p>
<h1 class="text">Welcome</h1>

Here, both elements will appear in blue color and with the same font size.

Important Points:

A class can be used on many elements.

One element can also have more than one class.

The class attribute is mainly used for styling and scripting.


# 7. What is the difference between the ‘id’ attribute and the ‘class’ attribute of HTML elements?

The id attribute and the class attribute in HTML are both used to identify elements, but they are different in their purpose and usage.

The id attribute is used to give a unique name to a single HTML element. This means the same id value should not be used for more than one element on the same webpage. It is mainly used when we want to identify one specific element for CSS styling, JavaScript, or linking.

The class attribute is used to give the same name to multiple elements. It is mainly used to group elements so that the same CSS style or JavaScript action can be applied to all of them.

Example of id:

<p id="para1">This is a paragraph.</p>

Here, para1 is unique and should be used for only one element.

Example of class:

<p class="text">Paragraph 1</p>
<p class="text">Paragraph 2</p>

Here, both paragraphs have the same class name text.

Main Differences:

Uniqueness

id is unique for one element only

class can be used for many elements

Usage

id is used to identify a specific element

class is used to group similar elements

CSS Symbol

id is represented by # in CSS

class is represented by . in CSS

CSS Example:

<style>
  #heading {
    color: red;
  }

  .text {
    color: blue;
  }
</style>

<h1 id="heading">Welcome</h1>
<p class="text">Paragraph 1</p>
<p class="text">Paragraph 2</p>


# 8. What are the various formatting tags in HTML?

HTML provides different formatting tags to change the appearance of text on a webpage. These tags are used to make text bold, italic, underlined, highlighted, smaller, or important.

Some common formatting tags in HTML are:

1. <b> tag
This tag is used to make text bold.

Example:

<b>This is bold text</b>

2. <strong> tag
This tag is used to show that the text is important. It usually appears in bold.

Example:

<strong>This is important text</strong>

3. <i> tag
This tag is used to make text italic.

Example:

<i>This is italic text</i>

4. <em> tag
This tag is used to emphasize text. It usually appears in italic.

Example:

<em>This is emphasized text</em>

5. <u> tag
This tag is used to

underline

text.

Example:

<u>This is underlined text</u>

6. <mark> tag
This tag is used to highlight text.

Example:

<mark>This is highlighted text</mark>

7. <small> tag
This tag is used to make text smaller.

Example:

<small>This is small text</small>

8. <del> tag
This tag is used to show deleted text.

Example:

<del>This text is deleted</del>

9. <ins> tag
This tag is used to show inserted text. It is usually underlined.

Example:

<ins>This is inserted text</ins>

10. <sub> tag
This tag is used to display subscript text.

Example:

H<sub>2</sub>O

11. <sup> tag
This tag is used to display superscript text.

Example:

x<sup>2</sup>


# 9. How is Cell Padding different from Cell Spacing?

Cell padding and cell spacing are both used in HTML tables, but they are different from each other.

Cell Padding is the space between the content of a cell and the border of that cell. It creates space inside the cell. If cell padding is more, the content will not touch the cell border and will look more clear.

Cell Spacing is the space between one cell and another cell in a table. It creates space outside the cells, between the borders of adjacent cells.

Example:
If we have a table, then:

Cell padding adds space inside each table cell

Cell spacing adds space between table cells

Main Difference:

Cell Padding → space inside the cell

Cell Spacing → space between the cells

Example in HTML:

<table border="1" cellpadding="10" cellspacing="5">
  <tr>
    <td>Name</td>
    <td>Age</td>
  </tr>
</table>

In this example:

cellpadding="10" gives space inside the cell

cellspacing="5" gives space between the cells


# 10. How can we club two or more rows or columns into a single row or column in an HTML table?


In an HTML table, we can combine two or more rows or columns by using the rowspan and colspan attributes.

The rowspan attribute is used to merge two or more rows into a single cell.
The colspan attribute is used to merge two or more columns into a single cell.

These attributes are written inside the <td> or <th> tag.

1. Using colspan
The colspan attribute combines multiple columns into one cell.

Example:

<table border="1">
  <tr>
    <th colspan="2">Student Details</th>
  </tr>
  <tr>
    <td>Name</td>
    <td>Age</td>
  </tr>
</table>

In this example, Student Details covers two columns.

2. Using rowspan
The rowspan attribute combines multiple rows into one cell.

Example:

<table border="1">
  <tr>
    <td rowspan="2">HTML</td>
    <td>Tag</td>
  </tr>
  <tr>
    <td>Attribute</td>
  </tr>
</table>

In this example, HTML covers two rows.


# 11. What is the difference between a block-level element and an inline element?

In HTML, elements are mainly divided into two types: block-level elements and inline elements. These elements are different in the way they appear on a webpage.

A block-level element always starts on a new line and takes up the full width available. This means it covers the entire horizontal space from left to right. Block-level elements are usually used to create the main structure of a webpage.

Examples of block-level elements are:

<div>

<p>

<h1> to <h6>

<ul>

<ol>

<li>

An inline element does not start on a new line. It only takes up as much width as necessary for its content. Inline elements are usually used inside block-level elements to style or mark a small part of text.

Examples of inline elements are:

<span>

<a>

<b>

<i>

<strong>

Example:

<div>This is a block-level element</div>
<span>This is an inline element</span>
<span>This is another inline element</span>

In the above example:

<div> starts on a new line and takes full width

<span> stays in the same line if there is enough space

Main Difference:

Block-level element starts on a new line and takes full width

Inline element does not start on a new line and takes only required width


# 12. How to create a Hyperlink in HTML?

A hyperlink in HTML is created by using the <a> tag. The <a> tag is also called the anchor tag. It is used to connect one webpage to another webpage, website, file, email address, or section of the same page.

To create a hyperlink, we use the href attribute inside the <a> tag. The href attribute contains the URL or address of the page where the link should go.

Syntax:

<a href="URL">Link Text</a>

Example:

<a href="https://www.google.com">Visit Google</a>

In this example:

<a> is the anchor tag

href is the attribute

"https://www.google.com" is the link address

Visit Google is the clickable text

When the user clicks on Visit Google, it opens the Google website.

Example of opening link in a new tab:

<a href="https://www.google.com" target="_blank">Visit Google</a>

Here, the target="_blank" attribute is used to open the link in a new tab.


# 13. What is the use of an iframe tag?

The <iframe> tag in HTML is used to display another webpage or document inside the current webpage. The word iframe stands for inline frame.

It allows a web page to embed external content such as another website, a video, a map, or another HTML page within a rectangular area on the page.

Syntax:

<iframe src="URL"></iframe>

Example:

<iframe src="https://example.com" width="400" height="300"></iframe>

In this example:

src specifies the URL of the page to display

width sets the width of the iframe

height sets the height of the iframe

Uses of iframe:

To show another webpage inside the current webpage

To embed videos from websites like YouTube

To display online maps

To include external documents or content

Example of iframe for YouTube video:

<iframe width="560" height="315" src="https://www.youtube.com/embed/example"></iframe>


# 14. What is the use of a span tag? Explain with example?

The <span> tag in HTML is used to select or style a small part of text or content inside a webpage. It is an inline element, so it does not start on a new line.

The <span> tag is mainly used when we want to apply CSS styling or JavaScript to a specific part of text without affecting the whole line or paragraph.

Unlike block-level elements, the <span> tag only takes as much space as needed.

Example:

<p>This is a <span style="color: red;">red</span> word in a sentence.</p>

In this example:

<p> creates a paragraph

<span> is used to select only the word red

style="color: red;" changes the color of that word to red

So, only the word red will appear in red color, while the rest of the sentence remains normal.

Another Example:

<p>My favorite color is <span style="font-weight: bold;">blue</span>.</p>

Here, only the word blue becomes bold.


# 15. To insert a picture as a background image of a web page, we use CSS. The background image is usually applied to the <body> tag so that the image appears behind all the content on the page.

We use the background-image property in CSS to set the image.

Syntax:

<body style="background-image: url('image.jpg');">

A better way is to use CSS inside the <style> tag.

Example:

<!DOCTYPE html>
<html>
<head>
  <style>
    body {
      background-image: url('background.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
    }
  </style>
</head>
<body>
  <h1>Welcome to My Web Page</h1>
  <p>This page has a background image.</p>
</body>
</html>

Explanation:

background-image: url('background.jpg'); → sets the image as background

background-size: cover; → makes the image cover the whole page

background-repeat: no-repeat; → prevents the image from repeating

background-position: center; → places the image in the center


# 16. How are active links different from normal links?

In HTML, links are used to connect one page to another. Active links and normal links are different based on their state.

A normal link is a link that has not been clicked by the user at that moment. It appears in its default form and is ready to be opened when the user clicks on it.

An active link is the link that is currently being clicked by the user. It remains active only for the short moment when the mouse button is pressed on the link.

So, the main difference is that a normal link is simply displayed on the webpage, while an active link shows the state of a link during the click action.

In CSS, these link states can be styled using pseudo-classes:

a:link for a normal link

a:active for an active link

Example:

<!DOCTYPE html>
<html>
<head>
  <style>
    a:link {
      color: blue;
    }
    a:active {
      color: red;
    }
  </style>
</head>
<body>
  <a href="https://example.com">Click Here</a>
</body>
</html>

In this example:

the link appears blue normally

when the user clicks and holds it, it becomes red


# 17. What are the different tags to separate sections of text?

In HTML, different tags are used to separate and organize sections of text on a webpage. These tags help in making the content clear, readable, and properly structured.

Some common tags used to separate sections of text are:

1. <p> tag
The <p> tag is used to define a paragraph. It separates text into different paragraphs.

Example:

<p>This is the first paragraph.</p>
<p>This is the second paragraph.</p>

2. <br> tag
The <br> tag is used to insert a line break. It moves the text to the next line without starting a new paragraph.

Example:

This is line one.<br>
This is line two.

3. <hr> tag
The <hr> tag is used to create a horizontal line. It visually separates sections of text.

Example:

<p>Section One</p>
<hr>
<p>Section Two</p>

4. Heading tags <h1> to <h6>
Heading tags are used to divide content into different sections with titles or headings.

Example:

<h1>Main Heading</h1>
<p>This is the content under the main heading.</p>
<h2>Sub Heading</h2>
<p>This is the content under the sub heading.</p>


# 18. What is SVG?

SVG stands for Scalable Vector Graphics. It is an XML-based format used to create two-dimensional graphics for web pages.

SVG is used to draw shapes, lines, text, icons, charts, and other graphics in a web browser. Since it is vector-based, the image does not lose quality when it is resized. That is why it is called scalable.

Unlike normal image formats like JPG or PNG, SVG images are made using code. This means they can be edited easily and can also be styled with CSS and controlled with JavaScript.

Features of SVG:

It is scalable without losing image quality

It is used for shapes, logos, icons, and diagrams

It can be edited using text editors

It supports CSS and JavaScript

It loads clearly on all screen sizes

Example of SVG:

In this example:

<svg> creates the SVG area

<circle> draws a circle

cx and cy set the position of the circle

r sets the radius

fill gives the color


# 19. What is difference between HTML and XHTML? 

HTML and XHTML are both markup languages used to create web pages, but they are different in their rules and syntax.

HTML stands for HyperText Markup Language. It is the standard language used to design and structure web pages. HTML is more flexible, which means the browser can still understand the code even if there are some mistakes.

XHTML stands for Extensible HyperText Markup Language. It is a stricter version of HTML and follows the rules of XML. In XHTML, the code must be written very properly and correctly.

Main Differences Between HTML and XHTML:

1. Syntax Rules

HTML is less strict

XHTML is very strict

2. Closing Tags

In HTML, some tags can be left unclosed

In XHTML, every tag must be properly closed

Example:

<br>

In XHTML:

<br />

3. Lowercase Tags

In HTML, tags can be written in uppercase or lowercase

In XHTML, all tags must be written in lowercase

4. Proper Nesting

HTML may work even if tags are not properly nested

XHTML requires proper nesting of all tags

Example:
Wrong:

<b><i>Text</b></i>

Correct in XHTML:

<b><i>Text</i></b>

5. Attributes

In HTML, attribute values may sometimes be written without quotes

In XHTML, all attribute values must be inside quotes

Example:
HTML:

<input type=text>

XHTML:

<input type="text" />


# 20. What are logical and physical tags in HTML?

In HTML, tags can be divided into logical tags and physical tags based on their purpose.

Physical tags are those tags which directly control the appearance of the text. They tell the browser how the text should look, such as bold, italic, or underline.

Examples of physical tags:

<b> for bold text

<i> for italic text

<u> for underlined text

Example:

<b>This is bold text</b>
<i>This is italic text</i>
<u>This is underlined text</u>

These tags focus on the style or physical appearance of the text.

Logical tags are those tags which tell the browser the meaning or importance of the text, not just its appearance. They describe the purpose of the text.

Examples of logical tags:

<strong> for important text

<em> for emphasized text

<cite> for title of a work

<code> for computer code

Example:

<strong>This is important text</strong>
<em>This is emphasized text</em>
<code>print("Hello")</code>

These tags focus on the meaning or logical importance of the content.

Main Difference:

Physical tags show how text looks

Logical tags show what the text means