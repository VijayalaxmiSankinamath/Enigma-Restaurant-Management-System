var modal = document.getElementById('id01');

window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

function openPage(pageName,elmnt,color) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
      tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablink");
    for (i = 0; i < tablinks.length; i++) {
      tablinks[i].style.backgroundColor = "";
    }
    document.getElementById(pageName).style.display = "block";
    elmnt.style.backgroundColor = color;
  }
  
  // Get the element with id="defaultOpen" and click on it

  window.onload = function() {
    document.getElementById("defaultOpen").click();
  };

//rating
function displayImages() {
  const reviewScore = document.getElementById('reviewScore').value;
  const imagesContainer = document.getElementById('imagesContainer');
  imagesContainer.innerHTML = '';

  if (reviewScore < 1 || reviewScore > 5) {
      alert('Please enter a score between 1 and 5');
      return;
  }

  for (let i = 0; i < reviewScore; i++) {
    const starImg = document.createElement('img');
    starImg.src = 'star.png'; // Replace with the path to your star image
    starImg.alt = 'Star';
    starImg.style.width = '20px'; // Set the desired width
    starImg.style.height = '20px'; // Set the desired height

    imagesContainer.appendChild(starImg);
  }
}


document.addEventListener('DOMContentLoaded', (event) => {
  // Date input
  const dateInput = document.getElementById('selectdate');
  
  // Get today's date in the format YYYY-MM-DD
  const today = new Date();
  const year = today.getFullYear();
  const month = (today.getMonth() + 1).toString().padStart(2, '0'); // Months are zero-based
  const day = today.getDate().toString().padStart(2, '0');
  const todayDate = `${year}-${month}-${day}`;
  
  // Set the min attribute to today's date
  dateInput.setAttribute('min', todayDate);
});

// Open the modal for demonstration purposes
document.getElementById('id01').style.display = 'block';
