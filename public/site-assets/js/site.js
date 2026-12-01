document.addEventListener('DOMContentLoaded',()=>{
  const isLanding=location.pathname.endsWith('/')||location.pathname.endsWith('/index.html');
  if(isLanding){history.scrollRestoration='manual';window.scrollTo(0,0);}
  const header=document.querySelector('.site-header');
  if(header){
    const syncHeader=()=>header.classList.toggle('scrolled',scrollY>20);
    syncHeader();
    addEventListener('scroll',syncHeader,{passive:true});
  }
  const menuButton=document.querySelector('[data-menu]');
  const navigation=document.querySelector('[data-nav]');
  const menuIcon=menuButton?.querySelector('.menu-icon');
  const setMenuState=(isOpen)=>{
    navigation?.classList.toggle('is-open',isOpen);
    menuIcon?.classList.toggle('is-open',isOpen);
    menuButton?.setAttribute('aria-expanded',String(isOpen));
    menuButton?.setAttribute('aria-label',isOpen?'Close menu':'Open menu');
  };
  menuButton?.addEventListener('click',event=>{
    event.stopPropagation();
    setMenuState(!navigation?.classList.contains('is-open'));
  });
  navigation?.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>setMenuState(false)));
  document.addEventListener('click',event=>{
    if(header&&!header.contains(event.target))setMenuState(false);
  });
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>entry.isIntersecting&&entry.target.classList.add('visible')),{threshold:.12});
  document.querySelectorAll('.reveal').forEach(element=>observer.observe(element));
  const artworkDialog=document.querySelector('[data-artwork-lightbox-dialog]');
  if(artworkDialog){
    const lightboxImage=artworkDialog.querySelector('[data-artwork-lightbox-image]');
    const lightboxTitle=artworkDialog.querySelector('[data-artwork-lightbox-title]');
    const lightboxDescription=artworkDialog.querySelector('[data-artwork-lightbox-description]');
    const closeLightbox=()=>artworkDialog.close();
    document.querySelectorAll('[data-artwork-lightbox]').forEach(trigger=>trigger.addEventListener('click',()=>{
      lightboxImage.src=trigger.dataset.image||'';
      lightboxImage.alt=trigger.querySelector('img')?.alt||trigger.dataset.title||'Artwork preview';
      if(lightboxTitle)lightboxTitle.textContent=trigger.dataset.title||'Artwork preview';
      if(lightboxDescription)lightboxDescription.textContent=trigger.dataset.description||'';
      artworkDialog.showModal();
    }));
    artworkDialog.querySelector('[data-artwork-lightbox-close]')?.addEventListener('click',closeLightbox);
    artworkDialog.addEventListener('click',event=>{if(event.target===artworkDialog)closeLightbox();});
  }
  const prefersReducedMotion=matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(!prefersReducedMotion){
    const sectionObserver=new IntersectionObserver(entries=>entries.forEach(entry=>{
      if(entry.isIntersecting){
        entry.target.classList.add('is-visible');
        sectionObserver.unobserve(entry.target);
      }
    }),{threshold:.13,rootMargin:'0px 0px -8%'});
    document.querySelectorAll('main > section:not(.home-intro)').forEach(section=>{
      const motionTargets=[...section.querySelectorAll(':scope > .container > *')];
      if(!motionTargets.length)return;
      section.classList.add('section-animated');
      motionTargets.forEach((target,index)=>target.style.setProperty('--section-delay',`${index*110}ms`));
      sectionObserver.observe(section);
    });
  }
  document.querySelectorAll('[data-parallax]').forEach(element=>addEventListener('scroll',()=>{element.style.transform=`translateY(${scrollY*.055}px)`},{passive:true}));
  const hero=document.querySelector('[data-hero]');
  if(hero&&!prefersReducedMotion){
    const updateHeroMotion=()=>{
      const travel=Math.min(scrollY/900,1);
      hero.style.setProperty('--hero-scroll',travel.toFixed(3));
    };
    updateHeroMotion();
    addEventListener('scroll',updateHeroMotion,{passive:true});
    hero.addEventListener('pointermove',event=>{
      if(innerWidth<961)return;
      const bounds=hero.getBoundingClientRect();
      const x=((event.clientX-bounds.left)/bounds.width-.5)*2;
      const y=((event.clientY-bounds.top)/bounds.height-.5)*2;
      hero.style.setProperty('--hero-pointer-x',x.toFixed(3));
      hero.style.setProperty('--hero-pointer-y',y.toFixed(3));
    });
    hero.addEventListener('pointerleave',()=>{
      hero.style.setProperty('--hero-pointer-x','0');
      hero.style.setProperty('--hero-pointer-y','0');
    });
  }
  window.lucide?.createIcons();
});
