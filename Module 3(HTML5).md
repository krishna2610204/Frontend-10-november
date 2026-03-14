# 1. What are the new tags added in HTML5?

HTML5 introduced many new tags to make web pages more meaningful, structured, and multimedia-friendly. These tags are mainly used for page layout, audio-video support, and better content organization.

Some important new tags added in HTML5 are:

Semantic tags:

<header> – defines the top section of a page or section

<footer> – defines the bottom section of a page or section

<section> – defines a section in a document

<article> – defines independent content

<aside> – defines side content like a sidebar

<nav> – defines navigation links

<main> – defines the main content of the page

Multimedia tags:

<audio> – used to add audio

<video> – used to add video

<source> – defines multiple media resources

<track> – adds subtitles or captions to media

Graphics and content tags:

<canvas> – used to draw graphics with JavaScript

<figure> – used for images, diagrams, or illustrations

<figcaption> – defines a caption for a figure

Form-related tags:

<datalist> – provides a list of predefined options

<output> – shows the result of a calculation

<progress> – shows the progress of a task

<meter> – shows a scalar measurement


# 2. How to embed audio and video in a webpage?

Audio and video can be embedded in a webpage by using the <audio> and <video> tags in HTML5. These tags allow media files to be played directly in the browser without using extra plugins.

Embedding Audio:
The <audio> tag is used to add sound or music to a webpage. The controls attribute is used to show play, pause, and volume buttons.

Example:

<audio controls>
  <source src="song.mp3" type="audio/mpeg">
  Your browser does not support the audio tag.
</audio>

Embedding Video:
The <video> tag is used to add video to a webpage. The controls attribute shows video controls like play, pause, and volume.

Example:

<video width="400" height="300" controls>
  <source src="movie.mp4" type="video/mp4">
  Your browser does not support the video tag.
</video>

Explanation:

<audio> is used for audio files

<video> is used for video files

<source> specifies the media file path and type

controls displays media controls for the user


# 3. Semantic element in HTML5?

Semantic elements in HTML5 are tags that clearly describe the meaning and purpose of the content inside them. These elements make the structure of a webpage more meaningful and easier to understand for browsers, developers, and search engines.

In older HTML, developers often used <div> tags for everything. But in HTML5, semantic elements were introduced to give proper meaning to different parts of a webpage.

Some common semantic elements in HTML5 are:

<header> – defines the header section of a page or section

<footer> – defines the footer section

<nav> – defines navigation links

<section> – defines a section of content

<article> – defines independent content like a blog post or article

<aside> – defines side content such as a sidebar

<main> – defines the main content of the page

<figure> – defines an image, diagram, or illustration

<figcaption> – defines a caption for a figure

Example:

<header>
  <h1>My Website</h1>
</header>

<nav>
  <a href="#">Home</a>
  <a href="#">About</a>
</nav>

<section>
  <article>
    <h2>HTML5 Semantic Tags</h2>
    <p>This is an article inside a section.</p>
  </article>
</section>

<footer>
  <p>Copyright 2026</p>
</footer>


# 4. Canvas and SVG tags

The <canvas> and <svg> tags in HTML5 are both used to create graphics on a webpage, but they work in different ways.

The <canvas> tag is used to draw graphics by using JavaScript. It is a pixel-based drawing area where we can create shapes, lines, text, animations, and games. Once a shape is drawn on canvas, it becomes part of the image.

Example of canvas:

<canvas id="myCanvas" width="200" height="100" style="border:1px solid black;"></canvas>

The <svg> tag stands for Scalable Vector Graphics. It is used to create vector-based graphics directly in HTML. SVG graphics do not lose quality when resized. It is mainly used for icons, logos, shapes, and diagrams.

Example of SVG:

Difference between Canvas and SVG:

Canvas is pixel-based and needs JavaScript for drawing

SVG is vector-based and uses XML tags

Canvas is better for games and animations

SVG is better for logos, icons, and scalable images