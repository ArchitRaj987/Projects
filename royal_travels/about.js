// Add simple fade-in effect when page loads
window.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('.about-heading, .about-maincontent, #about-img');
    sections.forEach((section, index) => {
      setTimeout(() => {
        section.classList.add('fade-in');
      }, index * 300); // Staggered animation
    });
  });
  