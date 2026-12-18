const teamData = [
    {
      name: 'Alice',
      position: 'Designer',
      img: '/images/alice.png',
      top: 'Alice is a passionate UI/UX designer who creates delightful user journeys.',
      bottom: 'She has 5+ years of experience in Figma, Adobe XD, and Webflow.'
    },
    {
      name: 'Bob',
      position: 'Developer',
      img: '/images/bob.png',
      top: 'Bob is a full-stack developer who specializes in Laravel and Vue.js.',
      bottom: 'He loves solving complex problems and building scalable systems.'
    },
    {
      name: 'Clara',
      position: 'Marketing',
      img: '/images/clara.png',
      top: 'Clara drives NoveLite’s community and growth through strategic campaigns.',
      bottom: 'She brings 8+ years in tech branding and social engagement.'
    }
  ];
  
  function selectTeamMember(index) {
    const data = teamData[index];
  
    const content = document.getElementById('teamContent');
    content.classList.add('fade-out');
  
    setTimeout(() => {
      document.getElementById('descTop').textContent = data.top;
      document.getElementById('descBottom').textContent = data.bottom;
      document.getElementById('teamImg').src = data.img;
  
      content.classList.remove('fade-out');
      content.classList.add('fade-in');
    }, 300);
  
    setTimeout(() => content.classList.remove('fade-in'), 600);
  }
  