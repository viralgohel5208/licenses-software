/*
Template Name: Larkon - Responsive 5 Admin Dashboard
Author: Techzaa
File: schedule js (fixed & integrated with Choices.js guests)
*/

class CalendarSchedule {

     constructor() {
          this.body = document.body;
          this.modal = new bootstrap.Modal(document.getElementById('event-modal'), { backdrop: 'static' });
          this.calendar = document.getElementById('calendar');
          this.formEvent = document.getElementById('forms-event');
          this.btnNewEvent = document.getElementById('btn-new-event');
          this.btnDeleteEvent = document.getElementById('btn-delete-event');
          this.btnSaveEvent = document.getElementById('btn-save-event');
          this.modalTitle = document.getElementById('modal-title');
          this.calendarObj = null;
          this.selectedEvent = null;
          this.newEventData = null;
          this.isExternalEvent = false; // flag to track events created by external drop
     }

     onEventClick(info) {
          this.formEvent?.reset();
          this.formEvent?.classList.remove('was-validated');
          this.newEventData = null;
          this.btnDeleteEvent.style.display = "block";
          this.modalTitle.text = ('Edit Event');
          this.selectedEvent = info.event;

          document.getElementById('event-title').value = this.selectedEvent.title || '';
          
          // Date & Time
          if (this.selectedEvent.start) {
              const dt = this.selectedEvent.start;
              const year   = dt.getFullYear();
              const month  = String(dt.getMonth() + 1).padStart(2, '0');
              const day    = String(dt.getDate()).padStart(2, '0');
              const hours  = String(dt.getHours()).padStart(2, '0');
              const minutes = String(dt.getMinutes()).padStart(2, '0');

              // Format => Y-m-d H:i
              const formatted = `${year}-${month}-${day} ${hours}:${minutes}`;
              document.getElementById('due_date').value = formatted;
          }

          // Other fields
          document.getElementById('location').value = this.selectedEvent.extendedProps.location || '';
          document.getElementById('description').value = this.selectedEvent.extendedProps.description || '';

          const categorySelect = document.getElementById('event-category');
          if (this.selectedEvent.extendedProps.category) {
               categorySelect.value = this.selectedEvent.extendedProps.category;
          }

          // ✅ Store guests in temp variable so Choices can pick up later
          const guests = this.selectedEvent.extendedProps.guests;
          if (guests) {
              window._selectedGuests = Array.isArray(guests)
                  ? guests.map(String)
                  : [String(guests)];
          } else {
              window._selectedGuests = [];
          }
          this.modal.show();
     }

     onSelect(info) {
          this.formEvent?.reset();
          this.formEvent?.classList.remove('was-validated');
          this.selectedEvent = null;
          this.newEventData = info;
          this.btnDeleteEvent.style.display = "none";
          this.modalTitle.text = ('Add New Event');
          this.calendarObj.unselect();

          if (info?.draggedEl) {
               const typeText = info.draggedEl.innerText.trim();
               const select = document.getElementById('event-category');
               for (let option of select.options) {
                    if (option.text.toLowerCase() === typeText.toLowerCase()) {
                         option.selected = true;
                         break;
                    }
               }
          }
          // Reset guest selection when adding new
          window._selectedGuests = [];

          this.modal.show();
     }

     onEventReceive(info) {
          this.formEvent?.reset();
          this.formEvent?.classList.remove('was-validated');

          this.selectedEvent = info.event;
          this.newEventData = null;
          this.isExternalEvent = true;

          this.btnDeleteEvent.style.display = "block";
          this.modalTitle.text = ('Add New Event');

          document.getElementById('event-title').value = this.selectedEvent.title || '';

          const categorySelect = document.getElementById('event-category');
          const className = (this.selectedEvent.classNames && this.selectedEvent.classNames[0]) || this.selectedEvent.className || '';
          let matched = false;
          for (let opt of categorySelect.options) {
               if (opt.getAttribute('data-ecolor') === className) {
                    opt.selected = true;
                    matched = true;
                    break;
               }
          }
          if (!matched && info?.draggedEl) {
               const typeText = info.draggedEl.innerText.trim();
               for (let opt of categorySelect.options) {
                    if (opt.text.toLowerCase() === typeText.toLowerCase()) {
                         opt.selected = true;
                         break;
                    }
               }
          }
          // Reset guests
          window._selectedGuests = [];

          this.modal.show();
     }

     init() {
          const self = this;
          const externalEventContainerEl = document.getElementById('external-events');

          new FullCalendar.Draggable(externalEventContainerEl, {
               itemSelector: '.external-event',
               eventData: function (eventEl) {
                    return {
                         title: "",
                         className: eventEl.getAttribute('data-class'),
                         extendedProps: {
                              categoryText: eventEl.innerText.trim()
                         }
                    };
               }
          });

          self.calendarObj = new FullCalendar.Calendar(self.calendar, {
              slotDuration: '00:30:00',
              slotMinTime: '07:00:00',
              slotMaxTime: '19:00:00',
              themeSystem: 'bootstrap',
              bootstrapFontAwesome: false,
              buttonText: {
                  today: 'Today',
                  month: 'Month',
                  week: 'Week',
                  day: 'Day',
                  list: 'List',
                  prev: 'Prev',
                  next: 'Next'
              },
              initialView: 'dayGridMonth',
              handleWindowResize: true,
              height: window.innerHeight - 200,
              headerToolbar: {
                  left: 'prev,next today',
                  center: 'title',
                  right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
              },
              events: {
                  url: "/calendar/events",
                  method: "GET",
                  failure: function () {
                      alert("There was an error while fetching events!");
                  }
              },
              editable: true,
              droppable: true,
              selectable: true,
              dateClick: function (info) {
                  self.onSelect(info);
              },
              eventClick: function (info) {
                  self.onEventClick(info);
              },
              eventReceive: function (info) {
                  self.onEventReceive(info);
              }
          });

          self.calendarObj.render();

          self.btnNewEvent.addEventListener('click', function (e) {
               self.onSelect({ date: new Date(), allDay: true });
          });

          self.formEvent?.addEventListener('submit', function (e) {
              e.preventDefault();
              const form = self.formEvent;

              if (form.checkValidity()) {
                  const formData = new FormData(form);

                  let url, method;
                  if (self.selectedEvent && self.selectedEvent.id) {
                      url = `/calendar/${self.selectedEvent.id}/update`;
                      method = "POST";
                  } else {
                      url = "/calendar/store";
                      method = "POST";
                  }

                  $.ajax({
                      url: url,
                      type: method,
                      data: formData,
                      processData: false,
                      contentType: false,
                      headers: {
                          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                      },
                      success: function (response) {
                          if (response.status === 'success') {
                              if (self.selectedEvent && self.selectedEvent.id) {
                                   // self.selectedEvent.setProp('title', response.event.title);
                                   // self.selectedEvent.setProp('classNames', [self.getClassByType(response.event.type)]);
                                   Swal.fire({
                                        icon: 'success',
                                        title: 'Updated!',
                                        text: 'Schedule has been updated successfully.',
                                        timer: 2000,
                                        showConfirmButton: false
                                   });
                              } else {
                                   // self.calendarObj.addEvent({
                                   //      id: response.event.id,
                                   //      title: response.event.title,
                                   //      start: response.event.start,
                                   //      className: self.getClassByType(response.event.type)
                                   // });
                                   Swal.fire({
                                        icon: 'success',
                                        title: 'Added!',
                                        text: 'Schedule has been added successfully.',
                                        timer: 2000,
                                        showConfirmButton: false
                                   });
                              }
                              self.modal.hide();
                          } else {
                              alert("Error: " + response.message);
                          }
                      },
                      error: function (xhr, status, error) {
                          console.error("AJAX Error:", error);
                          alert("Something went wrong. Please try again.");
                      }
                  });
              } else {
                  e.stopPropagation();
                  form.classList.add('was-validated');
              }
          });

          self.btnDeleteEvent.addEventListener('click', function () {
              if (self.selectedEvent && self.selectedEvent.id) {
                  Swal.fire({
                      title: 'Are you sure?',
                      text: "You won't be able to revert this!",
                      icon: 'warning',
                      showCancelButton: true,
                      confirmButtonColor: '#3085d6',
                      cancelButtonColor: '#d33',
                      confirmButtonText: 'Yes, delete it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                         $.ajax({
                              url: `/calendar/${self.selectedEvent.id}/delete`,
                              type: "DELETE",
                              headers: {
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                              },
                              success: function (response) {
                                   if (response.status === 'success') {
                                        Swal.fire({
                                             icon: 'success',
                                             title: 'Deleted!',
                                             text: 'Schedule has been deleted.',
                                             timer: 2000,
                                             showConfirmButton: false
                                        });
                                   }
                              }
                         });
                    }
                  });
              }
          });

          const modalEl = document.getElementById('event-modal');
          modalEl.addEventListener('hidden.bs.modal', function () {
               if (self.isExternalEvent && self.selectedEvent) {
                    const t = self.selectedEvent.title || '';
                    if (!t.trim()) {
                         try {
                              self.selectedEvent.remove();
                         } catch (err) {}
                    }
                    self.selectedEvent = null;
                    self.isExternalEvent = false;
               } else {
                    self.selectedEvent = null;
               }
          });
     }

}

document.addEventListener('DOMContentLoaded', function (e) {
     new CalendarSchedule().init();
     let guestChoices = null;
     document.getElementById('event-modal').addEventListener('shown.bs.modal', function () {
         const element = document.getElementById('choices-multiple-default');
         if (guestChoices) {
             guestChoices.destroy();
         }
         guestChoices = new Choices(element, {
             removeItemButton: true,
             placeholder: true,
             placeholderValue: 'Select users...',
         });

         if (window._selectedGuests && Array.isArray(window._selectedGuests)) {
             guestChoices.removeActiveItems();
             window._selectedGuests.forEach(id => {
                 guestChoices.setChoiceByValue(String(id));
             });
             window._selectedGuests = null;
         }
     });
});
