<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <link rel="stylesheet" href="{{ asset('public/ibcform/base.min.css')}}" />
  <link rel="stylesheet" href="{{ asset('public/ibcform/fancy.min.css')}}" />
  <link rel="stylesheet" href="{{ asset('public/ibcform/main.css')}}" />
  <script src="{{ asset('public/ibcform/compatibility.min.js')}}"></script>
  <script src="{{ asset('public/ibcform/theViewer.min.js')}}"></script>
  <script>
    try {
      theViewer.defaultViewer = new theViewer.Viewer({});
    } catch (e) {}
  </script>
  <title>IBC Application Form</title>
  <Style>
    /* Ensure the button is visible above other content */
#saveAsPdfBtn {
    position: fixed; /* Fixed position ensures it stays visible */
    top: 20px; /* Adjust vertical position */
    left: 20px; /* Adjust horizontal position */
    z-index: 9999; /* High z-index to bring it above other content */
    padding: 10px 20px;
    font-size: 16px;
    background-color: #007bff; /* Button background color */
    color: white; /* Button text color */
    border: none; /* Remove border */
    cursor: pointer; /* Pointer cursor on hover */
}

/* Add hover effect for button */
#saveAsPdfBtn:hover {
    background-color: #0056b3;
}
    /* CSS to define the custom print page size */
    @page {
      size: 50cm 71cm;
      /* A4 size - change this to any custom size, e.g., 8.5in 11in for letter */
      margin: 0cm;
      /* Adjust margins to suit your needs */
    }

    /* Print-specific styles */
    @media print {
      body {
        font-family: Arial, sans-serif;
      }

      /* Hide the "Save as PDF" button during printing */
      #saveAsPdfBtn {
        display: none;
      }

      /* You can add any other styles here to adjust how content appears during printing */
      #content {
        font-size: 16px;
      }
    }
  </style>
</head>

<body>
  <div id="content">

    <div id="sidebar">
      <div id="outline">
      </div>
    </div>
    <div id="page-container">
      <div id="pf1" class="pf w0 h0" data-page-no="1">
        <div class="pc pc1 w0 h0">
          <img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg1.png')}}" />
          <div class="t m0 x1 h1 y1 ff1 fs0 fc0 sc0 ls0 ws0">Please complete the below form and return to</div>
          <div class="t m0 x1 h1 y2 ff1 fs0 fc0 sc0 ls0 ws0">enquiries@ibc-manchester.com</div>
          <div class="t m0 x1 h1 y3 ff1 fs0 fc0 sc0 ls0 ws0">If completing the form by hand, please print </div>
          <div class="t m0 x1 h1 y4 ff1 fs0 fc0 sc0 ls0 ws0">clearly in black ink and BLOCK CAPITALS</div>
          <div class="t m0 x2 h2 y5 ff2 fs1 fc1 sc0 ls0 ws0">Application Form</div>

          <!-- Page 1 -->
          <div class="t m0 x3 h3 y6 ff2 fs0 fc2 sc0 ls0 ws0">Personal details</div>

          <div class="t m0 x4 h4 y7 ff1 fs2 fc0 sc0 ls0 ws0">Title</div>
          <div class="t m0 x9 h5 y26 ff1 fs3 fc0 sc0 ls0 ws0">(Mr/Mrs/Miss/etc)</div>
          <div class="c xe y2c w1 h7">
            <div class="t m0 x0 h8 y2d ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->title }}</div>
          </div>

          <div class="t m0 x5 h4 y8 ff1 fs2 fc0 sc0 ls0 ws0">First names </div>
          <div class="t m0 x5 h5 y9 ff1 fs3 fc0 sc0 ls0 ws0">(As shown on Photo ID)</div>
          <div class="c xe y2e w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->firstname }}</div>
          </div>

          <div class="t m0 x6 h4 y8 ff1 fs2 fc0 sc0 ls0 ws0">Surname </div>
          <div class="t m0 x6 h5 y9 ff1 fs3 fc0 sc0 ls0 ws0">(As shown on Photo ID)</div>
          <div class="c xf y30 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->surname }}</div>
          </div>

          <div class="t m0 x5 h4 ya ff1 fs2 fc0 sc0 ls0 ws0">Previous surname at 16th birthday <span class="fs3">(if applicable)</span></div>
          <div class="c x10 y31 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->previous_surname }}</div>
          </div>

          <div class="t m0 x5 h4 yb ff1 fs2 fc0 sc0 ls0 ws0">What is your preferred first name?</div>
          <div class="t m0 x5 h5 yc ff1 fs3 fc0 sc0 ls0 ws0">First name, or name you prefer to be called</div>
          <div class="c x11 y32 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->preferred_name }}</div>
          </div>

          <div class="t m0 x5 h4 yd ff1 fs2 fc0 sc0 ls0 ws0">Date of Birth</div>
          <div class="t m0 x5 h5 ye ff1 fs3 fc0 sc0 ls0 ws0">[dd/mm/yyyy]</div>
          <div class="c x23 y49 w7 h9">
            <div class="t m0 x24 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->dob }}</div>
          </div>

          <div class="t m0 x5 h4 yf ff1 fs2 fc0 sc0 ls0 ws0">What is your sex?</div>
          <div class="t m0 x5 h5 y10 ff1 fs3 fc0 sc0 ls0 ws0">Please use the sex recorded on one of your legal documents such as birth</div>
          <div class="t m0 x5 h5 y11 ff1 fs3 fc0 sc0 ls0 ws0">certificate, Gender Recognition Certificate, or passport</div>
          <div class="t m0 xa h4 y27 ff1 fs2 fc0 sc0 ls0 ws0">Male<span class="_ _0"> </span>Female<span class="_ _1"> </span>Other</div>
          <div class="c x12 y33 w3 ha" id="maleDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x14 y35 w3 ha" id="femaleDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x15 y33 w3 ha" id="otherDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>

          <script>
            // Replace this with the dynamic value from your backend
            var sex = "{{ $application->sex }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('maleDiv').style.display = 'none';
            document.getElementById('femaleDiv').style.display = 'none';
            document.getElementById('otherDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (sex === 'Male') {
              document.getElementById('maleDiv').style.display = 'block';
            } else if (sex === 'Female') {
              document.getElementById('femaleDiv').style.display = 'block';
            } else if (sex === 'Other') {
              document.getElementById('otherDiv').style.display = 'block';
            }
          </script>


          <div class="t m0 x3 h4 y12 ff1 fs2 fc0 sc0 ls0 ws0">Application source</div>
          <div class="c x22 y48 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">Skillsoft Overseas Education </div>
          </div>
          <div class="t m0 x3 h5 y13 ff1 fs3 fc0 sc0 ls0 ws0">If you have not applied through an agent, or through one of our current students, </div>
          <div class="t m0 x3 h5 y14 ff1 fs3 fc0 sc0 ls0 ws0">select &quot;Direct Applicant&quot;</div>

          <div class="t m0 x3 h4 y15 ff1 fs2 fc0 sc0 ls0 ws0">How did you hear about us?</div>
          <div class="t m0 xb h4 y28 ff1 fs2 fc0 sc0 ls0 ws0">Agent<span class="_ _2"> </span>Student<span class="_ _3"> </span>Social media<span class="_ _4"> </span>UCAS<span class="_ _5"> </span>Friend</div>
          <div class="c x16 y36 w3 ha" id="agentDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x17 y37 w4 hc" id="studentDiv">
            <div class="t m0 x13 hb y38 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x18 y39 w3 ha" id="socialmDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x19 y3a w3 ha" id="ucasDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1a y39 w4 hc" id="friendDiv">
            <div class="t m0 x13 hb y38 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>

          <script>
            // Replace this with the dynamic value from your backend
            var how_hear = "{{ $application->how_hear }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('agentDiv').style.display = 'none';
            document.getElementById('studentDiv').style.display = 'none';
            document.getElementById('socialmDiv').style.display = 'none';
            document.getElementById('ucasDiv').style.display = 'none';
            document.getElementById('friendDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (how_hear === 'Agent') {
              document.getElementById('agentDiv').style.display = 'block';
            } else if (how_hear === 'Student') {
              document.getElementById('studentDiv').style.display = 'block';
            } else if (how_hear === 'Social Media') {
              document.getElementById('socialmDiv').style.display = 'block';
            } else if (how_hear === 'UCAS') {
              document.getElementById('ucasDiv').style.display = 'block';
            } else if (how_hear === 'Friend') {
              document.getElementById('friendDiv').style.display = 'block';
            }
          </script>

          <div class="t m0 x3 h3 y20 ff2 fs0 fc2 sc0 ls0 ws0">Current or previous study at IBC Manchester </div>
          <div class="t m0 x3 h4 y23 ff1 fs2 fc0 sc0 ls0 ws0">Are you, or have you previously been, a student at <span class="ff2">IBC Manchester </span></div>
          <div class="t m0 xc h4 y29 ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x5 y3b w4 hc" id="machyesDiv">
            <div class="t m0 x13 hb y38 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b y3b w4 hc" id="machnoDiv">
            <div class="t m0 x13 hb y38 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var manchester = "{{ $application->manchester }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('machyesDiv').style.display = 'none';
            document.getElementById('machnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (manchester === 'Yes') {
              document.getElementById('machyesDiv').style.display = 'block';
            } else if (manchester === 'No') {
              document.getElementById('machnoDiv').style.display = 'block';
            }
          </script>

          <div class="t m0 x3 h3 y21 ff2 fs0 fc2 sc0 ls0 ws0">Last School, College or University Attended </div>
          <div class="t m0 x3 h4 y24 ff1 fs2 fc0 sc0 ls0 ws0">Was the last School, College or University that you attended (at the time you will start the course) situated within the UK?</div>
          <div class="t m0 xd h4 y2a ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x5 y3c w5 hd" id="lastscyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b y3e w6 he" id="lastscnoDiv">
            <div class="t m0 x1c hb y3f ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var last_school = "{{ $application->last_school }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('lastscyesDiv').style.display = 'none';
            document.getElementById('lastscnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (last_school === 'Yes') {
              document.getElementById('lastscyesDiv').style.display = 'block';
            } else if (last_school === 'No') {
              document.getElementById('lastscnoDiv').style.display = 'block';
            }
          </script>

          <div class="t m0 x8 h3 y22 ff2 fs0 fc2 sc0 ls0 ws0">Contact Details (Permanent Home Address) </div>
          <div class="t m0 x3 h4 y25 ff1 fs2 fc0 sc0 ls0 ws0">Please enter your permanent residence details here.</div>
          <div class="t m0 x3 h4 y16 ff1 fs2 fc0 sc0 ls0 ws0">House Name/Number</div>
          <div class="c x1f y42 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->house_no }}</div>
          </div>

          <div class="t m0 x7 h4 y17 ff1 fs2 fc0 sc0 ls0 ws0">Street</div>
          <div class="c x20 y43 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->street }}</div>
          </div>

          <div class="t m0 x3 h4 y19 ff1 fs2 fc0 sc0 ls0 ws0">Town/City</div>
          <div class="c xe y44 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->town_city }}</div>
          </div>

          <div class="t m0 x7 h4 y18 ff1 fs2 fc0 sc0 ls0 ws0">Post Code</div>
          <div class="c x20 y44 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->post_code }}</div>
          </div>

          <div class="t m0 x3 h4 y1a ff1 fs2 fc0 sc0 ls0 ws0">Country</div>
          <div class="c xe y45 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->country }}</div>
          </div>

          <div class="t m0 x7 h4 y1c ff1 fs2 fc0 sc0 ls0 ws0">Email</div>
          <div class="c x21 y46 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->email }}</div>
          </div>

          <div class="t m0 x3 h4 y1b ff1 fs2 fc0 sc0 ls0 ws0">Mobile</div>
          <div class="c xe y47 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->mobile }}</div>
          </div>

          <div class="t m1 x7 h6 y1d ff1 fs4 fc0 sc0 ls0 ws0">Phone (Landline)</div>
          <div class="c x21 y47 w2 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->phone }}</div>
          </div>

          <div class="t m0 x3 h4 y1e ff1 fs2 fc0 sc0 ls0 ws0">Is your term-time address different to the above?</div>
          <div class="t m0 xc h4 y2b ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x1d y40 w5 hd" id="termtyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1e y41 w5 hd" id="termtnoDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔`</div>
          </div>
          <div class="t m0 x3 h5 y1f ff1 fs3 fc0 sc0 ls0 ws0">If you do not yet know your term time address, you will be able to update your details when you enrol or start the course</div>

          <script>
            // Replace this with the dynamic value from your backend
            var term_time_address = "{{ $application->term_time_address }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('termtyesDiv').style.display = 'none';
            document.getElementById('termtnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (term_time_address === 'Yes') {
              document.getElementById('termtyesDiv').style.display = 'block';
            } else if (term_time_address === 'No') {
              document.getElementById('termtnoDiv').style.display = 'block';
            }
          </script>

        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>

      <div id="pf2" class="pf w0 h0" data-page-no="2">
        <div class="pc pc2 w0 h0"><img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg2.png')}}" />
          <div class="t m0 x25 h3 y4a ff2 fs0 fc2 sc0 ls0 ws0">Course</div>
          <div class="t m0 x25 h3 y4b ff2 fs0 fc1 sc0 ls0 ws0">From the list below please select the type of course you are applying for.</div>
          <div class="t m0 x25 h1 y4c ff1 fs0 fc1 sc0 ls0 ws0">If you need any information about the types of course we offer, and the entry requirements, please visit our </div>
          <div class="t m0 x25 h1 y4d ff1 fs0 fc1 sc0 ls0 ws0">website www.ibc-manchester.com</div>
          <div class="t m0 x26 h4 y4e ff1 fs2 fc1 sc0 ls0 ws0">International Foundation Diploma (L3)</div>
          <div class="t m0 x26 h4 y4f ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Business Management (L5)</div>
          <div class="t m0 x26 h4 y50 ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Computing (L5)</div>
          <div class="t m0 x26 h4 y51 ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Hospitality Management (L5)</div>
          <div class="t m0 x26 h4 y52 ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Petroleum Engineering (L5)</div>
          <div class="t m0 x26 h4 y53 ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Mechanical Engineering (L5)</div>
          <div class="t m0 x26 h4 y54 ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Electrical Engineering (L5)</div>
          <div class="t m0 x26 h4 y55 ff1 fs2 fc1 sc0 ls0 ws0">Higher Nationals Health and Social Care (L5)</div>
          <div class="t m0 x26 h4 y56 ff1 fs2 fc1 sc0 ls0 ws0">Post-Graduate Diploma in Strategic Leadership &amp; Management (L7)</div>
          <div class="c x25 y5b w5 hd" id="internationalDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y5c w5 hd" id="businessDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y5d w5 hd" id="computingDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y5e w5 hd" id="hospitalityDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y5f w5 hd" id="petroleumDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x28 y60 w5 hd" id="mechanicalDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y61 w5 hd" id="electricalDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y62 w5 hd" id="healthDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x24 y63 w5 hd" id="diplomaDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var course = "{{ $application->course }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('internationalDiv').style.display = 'none';
            document.getElementById('businessDiv').style.display = 'none';
            document.getElementById('computingDiv').style.display = 'none';
            document.getElementById('hospitalityDiv').style.display = 'none';
            document.getElementById('petroleumDiv').style.display = 'none';
            document.getElementById('mechanicalDiv').style.display = 'none';
            document.getElementById('electricalDiv').style.display = 'none';
            document.getElementById('healthDiv').style.display = 'none';
            document.getElementById('diplomaDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (course === 'International Foundation Diploma (L3)') {
              document.getElementById('internationalDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Business Management (L5)') {
              document.getElementById('businessDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Computing (L5)') {
              document.getElementById('computingDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Hospitality Management (L5)') {
              document.getElementById('hospitalityDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Petroleum Engineering (L5)') {
              document.getElementById('petroleumDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Mechanical Engineering (L5)') {
              document.getElementById('mechanicalDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Electrical Engineering (L5)') {
              document.getElementById('electricalDiv').style.display = 'block';
            } else if (course === 'Higher Nationals Health and Social Care (L5)') {
              document.getElementById('healthDiv').style.display = 'block';
            } else if (course === 'Post-Graduate Diploma in Strategic Leadership & Management (L7)') {
              document.getElementById('diplomaDiv').style.display = 'block';
            }
          </script>



          <div class="t m0 x25 h1 y57 ff1 fs0 fc0 sc0 ls0 ws0">Select the date you want to start the course:</div>
          <div class="t m0 x27 h4 y58 ff1 fs2 fc1 sc0 ls0 ws0">September</div>
          <div class="t m0 x26 h4 y59 ff1 fs2 fc1 sc0 ls0 ws0">January</div>
          <div class="t m0 x26 h4 y5a ff1 fs2 fc1 sc0 ls0 ws0">April</div>
          <div class="c x28 y64 w5 hd" id="costartsepDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x25 y65 w5 hd" id="costartjanDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x25 y66 w5 hd" id="costartapriDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var course_start = "{{ $application->course_start }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('costartsepDiv').style.display = 'none';
            document.getElementById('costartjanDiv').style.display = 'none';
            document.getElementById('costartapriDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (course_start === 'September') {
              document.getElementById('costartsepDiv').style.display = 'block';
            } else if (course_start === 'January') {
              document.getElementById('costartjanDiv').style.display = 'block';
            } else if (course_start === 'April') {
              document.getElementById('costartapriDiv').style.display = 'block';
            }
          </script>
        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>





      <div id="pf3" class="pf w0 h0" data-page-no="3">
        <div class="pc pc3 w0 h0"><img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg3.png')}}" />
          <div class="t m0 x29 h3 y67 ff2 fs0 fc2 sc0 ls0 ws0">Nationality</div>
          <div class="t m0 x29 h4 y68 ff1 fs2 fc0 sc0 ls0 ws0">What is your country of birth?</div>
          <div class="c x2d y8e w9 h13">
            <div class="t m0 x0 h8 y8f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->country_birth }}</div>
          </div>
          <div class="t m0 x29 h5 y69 ff1 fs3 fc0 sc0 ls0 ws0">For the purpose of this question, select United Kingdom if you were born in the Channel Islands or </div>
          <div class="t m0 x29 h5 y6a ff1 fs3 fc0 sc0 ls0 ws0">Isle of Man</div>

          <div class="t m0 x29 h4 y6e ff1 fs2 fc0 sc0 ls0 ws0">What is your nationality?</div>
          <div class="c x2e y90 w9 h13">
            <div class="t m0 x0 h8 y8f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->nationality }}</div>
          </div>
          <div class="t m0 x29 h5 y6f ff1 fs3 fc0 sc0 ls0 ws0">Select your nationality as it appears in your passport. If you have dual nationality, select the</div>
          <div class="t m0 x29 h5 y70 ff1 fs3 fc0 sc0 ls0 ws0">nationality that provides you with the right to study in the UK without a student visa.</div>

          <div class="t m0 x29 h4 y6b ff1 fs2 fc0 sc0 ls0 ws0">Dual Nationality</div>
          <div class="c x2e y91 w9 h13">
            <div class="t m0 x0 h8 y8f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->dual_nationality }}</div>
          </div>
          <div class="t m0 x29 h5 y6c ff1 fs3 fc0 sc0 ls0 ws0">If you have dual nationality, select your first nationality in the previous box and your second </div>
          <div class="t m0 x29 h5 y6d ff1 fs3 fc0 sc0 ls0 ws0">nationality here</div>


          <div class="t m0 x29 h1 y71 ff2 fs0 fc2 sc0 ls0 ws0">Date of Entry in the UK <span class="ff1">(If Applicable) </span></div>
          <div class="t m0 x29 h4 y72 ff1 fs2 fc0 sc0 ls0 ws0">If you are already living in the UK, please tell us the date when you first arrived in the UK</div>
          <div class="c x4 y92 w7 h9">
            <div class="t m0 x24 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->dateofentry }}</div>
          </div>
          <div class="t m0 x3 h5 y74 ff1 fs3 fc0 sc0 ls0 ws0">[dd/mm/yyyy]</div>

          <div class="t m0 x29 h3 y73 ff2 fs0 fc2 sc0 ls0 ws0">Right to Reside in the UK </div>
          <div class="t m0 x29 h4 y75 ff1 fs2 fc0 sc0 ls0 ws0">If you have the right to reside in the UK, please mention your residential category.</div>
          <div class="t m0 x29 hf y76 ff2 fs3 fc0 sc0 ls0 ws0">*If Applicable. Non- UK Nationals only</div>
          <div class="c x5 y8c w8 h12">
            <div class="t m0 x0 h8 y8d ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->reside }}</div>
          </div>

          <div class="t m0 x29 h3 y77 ff2 fs0 fc2 sc0 ls0 ws0">Passport</div>
          <div class="t m0 x29 h4 y78 ff1 fs2 fc0 sc0 ls0 ws0">Do you have a current passport?</div>
          <div class="t m0 xc h4 y79 ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x20 y8a w5 hd" id="currpassyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x5 y8b w5 hd" id="currpassnoDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var current_passport = "{{ $application->current_passport }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('currpassyesDiv').style.display = 'none';
            document.getElementById('currpassnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (current_passport === 'Yes') {
              document.getElementById('currpassyesDiv').style.display = 'block';
            } else if (current_passport === 'No') {
              document.getElementById('currpassnoDiv').style.display = 'block';
            }
          </script>

          <div class="t m0 x29 h3 y7b ff2 fs0 fc2 sc0 ls0 ws0">First Degree</div>
          <div class="t m0 x29 h4 y7a ff1 fs2 fc0 sc0 ls0 ws0">Have you completed a first degree in the UK or any other country?</div>
          <div class="t m0 x2a h4 y7d ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x2c y88 w5 hd" id="fisrtdegyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b y89 w5 hd" id="fisrtdegnoDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="t m0 x29 h5 y7c ff1 fs3 fc0 sc0 ls0 ws0">If you have completed a first degree, please provide full details below (in the Qualifications section)</div>
          <script>
            // Replace this with the dynamic value from your backend
            var first_degree = "{{ $application->first_degree }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('fisrtdegyesDiv').style.display = 'none';
            document.getElementById('fisrtdegnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (first_degree === 'Yes') {
              document.getElementById('fisrtdegyesDiv').style.display = 'block';
            } else if (first_degree === 'No') {
              document.getElementById('fisrtdegnoDiv').style.display = 'block';
            }
          </script>

          <div class="t m0 x29 h3 y7e ff2 fs0 fc2 sc0 ls0 ws0">5 GCSEs (Level 2), or Equivalent Level 2 Qualifications </div>
          <div class="t m0 x3 h10 y7f ff1 fs6 fc1 sc0 ls0 ws0">For all undergraduate degrees with a Foundation Year, you will be required to provide proof that you have 5 GCSEs or </div>
          <div class="t m0 x3 h10 y80 ff1 fs6 fc1 sc0 ls0 ws0">equivalent qualifications. If you do not have 5 GCSEs or equivalent qualifications, state &quot;NO&quot; and you will be invited to </div>
          <div class="t m0 x3 h10 y81 ff1 fs6 fc1 sc0 ls0 ws0">complete our English language assessments and attend an interview (free of charge).</div>
          <div class="t m0 x3 h10 y82 ff1 fs6 fc1 sc0 ls0 ws0"> </div>
          <div class="t m0 x3 h10 y83 ff1 fs6 fc1 sc0 ls0 ws0">Do you have at least 5 GCSEs (Level 2), or equivalent Level 2 qualifications, at Grade 4 (or C) or above?</div>
          <div class="t m0 x2b h11 y84 ff2 fs2 fc0 sc0 ls0 ws0"> </div>
          <div class="t m0 xc h4 y85 ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x5 y87 w5 hd" id="gcsesyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b y87 w5 hd" id="gcsesnoDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var gcses = "{{ $application->gcses }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('gcsesyesDiv').style.display = 'none';
            document.getElementById('gcsesnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (gcses === 'Yes') {
              document.getElementById('gcsesyesDiv').style.display = 'block';
            } else if (gcses === 'No') {
              document.getElementById('gcsesnoDiv').style.display = 'block';
            }
          </script>
          <div class="t m0 x3 h5 y86 ff1 fs3 fc1 sc0 ls0 ws0">If you don&apos;t (and you do not require a student visa) you will be able to take our admissions assessments.</div>
        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>

      <div id="pf4" class="pf w0 h0" data-page-no="4">
        <div class="pc pc4 w0 h0"><img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg4.png')}}" />
          <div class="t m0 x29 h3 yac ff2 fs0 fc2 sc0 ls0 ws0">GCSE English Language (Level 2), or Equivalent Level 2 Qualification</div>
          <div class="t m0 x3 h10 yad ff1 fs6 fc1 sc0 ls0 ws0">For all undergraduate degrees, you will be required to provide proof of your English language qualification. If you do not have a </div>
          <div class="t m0 x3 h10 yae ff1 fs6 fc1 sc0 ls0 ws0">GCSE or equivalent qualification, state &quot;NO&quot; and you will be invited to complete our English language assessments and attend an </div>
          <div class="t m0 x3 h10 yaf ff1 fs6 fc1 sc0 ls0 ws0">interview (free of charge).</div>
          <div class="t m0 x3 h10 yb0 ff1 fs6 fc1 sc0 ls0 ws0"> </div>
          <div class="t m0 x3 h10 yb1 ff1 fs6 fc1 sc0 ls0 ws0">Do you have GCSE English Language, or an equivalent English Language Level 2 qualification, at Grade 4 (or C) or above?</div>
          <div class="t m0 xc h4 yb2 ff1 fs2 fc0 sc0 ls0 ws0">Yes<span class="_ _6"> </span>No</div>
          <div class="c x5 yc0 wb ha" id="langengyesDiv">
            <div class="t m0 x1c hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b yc0 wb ha" is="langengnoDiv">
            <div class="t m0 x1c hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var english_language = "{{ $application->english_language }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('langengyesDiv').style.display = 'none';
            document.getElementById('langengnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (english_language === 'Yes') {
              document.getElementById('langengyesDiv').style.display = 'block';
            } else if (english_language === 'No') {
              document.getElementById('langengnoDiv').style.display = 'block';
            }
          </script>

          <div class="t m0 x29 h3 y97 ff2 fs0 fc2 sc0 ls0 ws0">Last School, College or University Attended (at the time you will start the course) </div>
          <div class="t m0 x29 h4 y98 ff1 fs2 fc0 sc0 ls0 ws0">Name of the last School, College or University attended at the time you start the course<span class="ff2"> </span></div>
          <div class="c x3 y60 wc h15">
            <div class="t m0 x0 h8 yc1 ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->last_attended }}</div>
          </div>
          <div class="t m0 x3 h4 y93 ff1 fs2 fc0 sc0 ls0 ws0">Street</div>
          <div class="c x1f ybd w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->attend_street }}</div>
          </div>
          <div class="t m0 x2f h4 y94 ff1 fs2 fc0 sc0 ls0 ws0">City</div>
          <div class="c x20 ybf w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->attend_city }}</div>
          </div>
          <div class="t m0 x2f h4 y95 ff1 fs2 fc0 sc0 ls0 ws0">Post Code (UK Only)</div>
          <div class="c x20 ybe w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->attend_postcode }}</div>
          </div>
          <div class="t m0 x3 h4 y96 ff1 fs2 fc0 sc0 ls0 ws0">Country</div>
          <div class="c x1f ybe w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->attend_country }} </div>
          </div>


          <div class="t m0 x29 h3 y9b ff2 fs0 fc2 sc0 ls0 ws0">Qualifications taken or to be taken (start with the highest qualification) </div>
          <div class="t m0 x29 h4 y9c ff1 fs2 fc0 sc0 ls0 ws0">Please select your qualification from the drop down list. Select &quot;other&quot; if your qualification is not found or &quot;I have no </div>
          <div class="t m0 x29 h4 y9d ff1 fs2 fc0 sc0 ls0 ws0">qualifications&quot; if you do not have any qualifications or have lost your certificates. If your qualification is not found, </div>
          <div class="t m0 x29 h4 y9e ff1 fs2 fc0 sc0 ls0 ws0">please provide details in the &quot;Additional and other qualifications&quot; section below.</div>
          <div class="t m0 x29 h5 y9f ff1 fs3 fc1 sc0 ls0 ws0">E.g. Pearson BTEC</div>
          <div class="t m0 x29 h4 ya0 ff1 fs2 fc0 sc0 ls0 ws0">Qualification 1</div>
          <div class="c x33 yb9 w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->qualification }} </div>
          </div>
          <div class="t m0 x30 h4 ya1 ff1 fs2 fc0 sc0 ls0 ws0">Subject</div>
          <div class="c x34 ybc w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->subject }} </div>
          </div>
          <div class="t m0 x32 h5 ya5 ff1 fs3 fc1 sc0 ls0 ws0">E.g. Business Studies</div>
          <div class="t m0 x29 h4 ya2 ff1 fs2 fc0 sc0 ls0 ws0">Awarding Body</div>
          <div class="c x1f yba w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->awarding }} </div>
          </div>
          <div class="t m0 x29 h4 ya3 ff1 fs2 fc0 sc0 ls0 ws0">Grade</div>
          <div class="c x33 ybb w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->grade }} </div>
          </div>
          <div class="t m0 x31 h5 ya4 ff1 fs3 fc0 sc0 ls0 ws0">Leave blank if you have not yet completed the Qualification</div>
          <div class="t m0 x30 h4 ya3 ff1 fs2 fc0 sc0 ls0 ws0">Qualification Year</div>
          <div class="c x20 ybb w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->qualif_year }} </div>
          </div>
          <div class="t m0 x30 h5 ya4 ff1 fs3 fc0 sc0 ls0 ws0">Year when you completed (or will complete) the Qualification</div>


          <div class="t m0 x29 h4 yab ff1 fs2 fc0 sc0 ls0 ws0">Please tick this box if you would like to add an additional qualifcation</div>

          <div class="t m0 x31 h4 ya8 ff1 fs2 fc0 sc0 ls0 ws0">Qualification 2</div>
          <div class="c x12 yb5 w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->qualification_2 }} </div>
          </div>
          <div class="t m0 x30 h4 ya9 ff1 fs2 fc0 sc0 ls0 ws0">Subject</div>
          <div class="c x34 yb6 w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->subject_2 }}</div>
          </div>

          <div class="t m0 x31 h4 yaa ff1 fs2 fc0 sc0 ls0 ws0">Awarding Body</div>
          <div class="c x1f yb6 w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->awarding_2 }} </div>
          </div>
          <div class="t m0 x31 h4 ya6 ff1 fs2 fc0 sc0 ls0 ws0">Grade</div>
          <div class="c x33 yb7 w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->grade_2 }} </div>
          </div>

          <div class="t m0 x31 h5 ya7 ff1 fs3 fc0 sc0 ls0 ws0">Leave blank if you have not yet completed the Qualification</div>
          <div class="t m0 x30 h4 ya6 ff1 fs2 fc0 sc0 ls0 ws0">Qualification Year</div>
          <div class="c x34 yb8 w1 h9">
            <div class="t m0 x0 h8 y2f ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->qualif_year_2 }} </div>
          </div>
          <div class="t m0 x30 h5 ya7 ff1 fs3 fc0 sc0 ls0 ws0">Year when you completed (or will complete) the Qualification</div>

          <div class="t m0 x29 h3 y9a ff2 fs0 fc2 sc0 ls0 ws0">Additional and other qualifications</div>
          <div class="t m0 x29 h4 y99 ff1 fs2 fc0 sc0 ls0 ws0">List any additional qualifications (or qualifications not found) in the box below</div>
          <div class="c x5 yb3 wa h14">
            <div class="t m0 x0 h8 yb4 ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->add_qualif_3 }}</div>
          </div>

        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>




      <div id="pf5" class="pf w0 h0" data-page-no="5">
        <div class="pc pc5 w0 h0"><img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg5.png')}}" />
          <div class="t m0 x29 h3 yc4 ff2 fs0 fc1 sc0 ls0 ws0">Please provide details of an academic or professional referee. Your referee will receive an email from us.</div>
          <div class="t m0 x29 h3 yc5 ff2 fs0 fc1 sc0 ls0 ws0">Your referee should not be related to you.</div>

          <div class="t m0 x31 h3 yc2 ff2 fs0 fc2 sc0 ls0 ws0">Reference details - General</div>
          <div class="t m0 x29 h4 yc6 ff1 fs2 fc0 sc0 ls0 ws0">Title</div>
          <div class="t m0 x26 h5 yeb ff1 fs3 fc0 sc0 ls0 ws0">(Mr/Mrs/Miss/etc)</div>
          <div class="c x12 yf9 w7 h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_title }}</div>
          </div>
          <div class="t m0 x29 h4 yc7 ff1 fs2 fc0 sc0 ls0 ws0">First Name</div>
          <div class="c x12 yfb w7 h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_firstname }}</div>
          </div>
          <div class="t m0 x6 h4 yc8 ff1 fs2 fc0 sc0 ls0 ws0">Last Name</div>
          <div class="c x20 yfb w7 h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_surname }}</div>
          </div>
          <div class="t m0 x29 h4 yc9 ff1 fs2 fc0 sc0 ls0 ws0">Email</div>
          <div class="c x33 yfc w7 h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_email }}</div>
          </div>
          <div class="t m0 x6 h4 yca ff1 fs2 fc0 sc0 ls0 ws0">Phone</div>
          <div class="c x21 yfc w7 h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_phone }}</div>
          </div>
          <div class="t m0 x29 h4 ycb ff1 fs2 fc0 sc0 ls0 ws0">Position/Occupation</div>
          <div class="c x33 yfd w7 h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_position }}</div>
          </div>

          <div class="t m0 x35 h4 ycc ff1 fs2 fc0 sc0 ls0 ws0"> How does your referee know you?</div>
          <div class="t m0 x38 h4 yec ff1 fs2 fc0 sc0 ls0 ws0">Manager</div>
          <div class="t m0 x39 h4 yed ff1 fs2 fc0 sc0 ls0 ws0">Colleague<span class="_ _7"> </span>Teacher</div>
          <div class="t m0 x3a h4 yee ff1 fs2 fc0 sc0 ls0 ws0">Other<span class="_ _8"></span>Careers Advisor</div>
          <div class="c x40 yff wb ha" id="managerDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x41 yff wb ha" id="colleagueDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x42 yff wb ha" id="teacherDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x42 y100 wb ha" id="otherssDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x40 y101 wb ha" id="careersadvDiv">
            <div class="t m0 x13 hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var ref_role = "{{ $application->ref_role }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('managerDiv').style.display = 'none';
            document.getElementById('colleagueDiv').style.display = 'none';
            document.getElementById('teacherDiv').style.display = 'none';
            document.getElementById('otherssDiv').style.display = 'none';
            document.getElementById('careersadvDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (ref_role === 'Manager') {
              document.getElementById('managerDiv').style.display = 'block';
            } else if (ref_role === 'Colleague') {
              document.getElementById('colleagueDiv').style.display = 'block';
            } else if (ref_role === 'Teacher') {
              document.getElementById('teacherDiv').style.display = 'block';
            } else if (ref_role === 'Other') {
              document.getElementById('otherssDiv').style.display = 'block';
            } else if (ref_role === 'Careers Advisor') {
              document.getElementById('careersadvDiv').style.display = 'block';
            }
          </script>




          <div class="t m0 x29 h4 ycd ff1 fs2 fc0 sc0 ls0 ws0">If you stated &quot;other&quot; in the above box, please specify how your referee knows you</div>
          <div class="c x3f yfe wf h18">
            <div class="t m0 x0 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ref_other }}</div>
          </div>

          <div class="t m0 x31 h3 yc3 ff2 fs0 fc2 sc0 ls0 ws0">Disability</div>
          <div class="t m0 x29 h4 yce ff1 fs2 fc1 sc0 ls0 ws0">We are fully committed to supporting students with an impairment, long term health condition, mental health difficulty or </div>
          <div class="t m0 x29 h4 ycf ff1 fs2 fc1 sc0 ls0 ws0">specific learning difficulty.</div>
          <div class="t m0 x29 h4 yd0 ff1 fs2 fc1 sc0 ls0 ws0">Declaring such a condition does not affect the academic selection process. The reason why we ask you to declare an </div>
          <div class="t m0 x29 h4 yd1 ff1 fs2 fc1 sc0 ls0 ws0">impairment, long term health condition, mental health difficulty or specific learning difficulty is to ensure our Disability and </div>
          <div class="t m0 x29 h4 yd2 ff1 fs2 fc1 sc0 ls0 ws0">Wellbeing Team can provide you with any support that you may require. </div>
          <div class="t m0 x29 h4 yd3 ff1 fs2 fc1 sc0 ls0 ws0">You can email our Disability and Wellbeing Team if you want to find out more about how we can support you, or if you </div>
          <div class="t m0 x29 h4 yd4 ff1 fs2 fc1 sc0 ls0 ws0">want to have a confidential discussion before or after submitting an application.</div>
          <div class="t m0 x3 h11 yd5 ff2 fs2 fc1 sc0 ls0 ws0">Do you have an impairment that has a substantial impact on your ability to carry out day-to-day activities?</div>
          <div class="t m0 x29 h11 yd6 ff2 fs2 fc1 sc0 ls0 ws0">Please select all that apply</div>

          <div class="t m0 x37 h5 yda ff1 fs3 fc1 sc0 ls0 ws0">I have no known disability</div>

          <div class="t m0 x37 h5 ydb ff1 fs3 fc1 sc0 ls0 ws0">Blind or a serious visual impairment </div>
          <div class="t m0 x37 h5 ydc ff1 fs3 fc1 sc0 ls0 ws0">uncorrected by glasses</div>

          <div class="t m0 x37 h5 ydf ff1 fs3 fc1 sc0 ls0 ws0">A social/communication impairment </div>
          <div class="t m0 x37 h5 ye0 ff1 fs3 fc1 sc0 ls0 ws0">such as Asperger&apos;s syndrome/other </div>
          <div class="t m0 x37 h5 ye1 ff1 fs3 fc1 sc0 ls0 ws0">autistic spectrum disorder</div>

          <div class="t m0 x37 h5 ydd ff1 fs3 fc1 sc0 ls0 ws0">A disability, impairment or medical </div>
          <div class="t m0 x37 h5 yde ff1 fs3 fc1 sc0 ls0 ws0">condition that is not listed</div>

          <div class="t m0 x14 h5 ye2 ff1 fs3 fc1 sc0 ls0 ws0">I prefer not to say if I have a disability</div>

          <div class="t m0 x14 h5 ye3 ff1 fs3 fc1 sc0 ls0 ws0">A specific learning difficulty such as </div>
          <div class="t m0 x14 h5 ye4 ff1 fs3 fc1 sc0 ls0 ws0">dyslexia, dyspraxia or AD(H)D</div>

          <div class="t m0 x14 h5 ye5 ff1 fs3 fc1 sc0 ls0 ws0">A long standing illness or health condition </div>
          <div class="t m0 x14 h5 ye6 ff1 fs3 fc1 sc0 ls0 ws0">such as cancer, HIV, diabetes, chronic heart </div>
          <div class="t m0 x14 h5 ye7 ff1 fs3 fc1 sc0 ls0 ws0">disease, or epilepsy</div>

          <div class="t m0 x36 h5 yd7 ff1 fs3 fc1 sc0 ls0 ws0">Deaf or a serious hearing impairment</div>

          <div class="t m0 x36 h5 yd8 ff1 fs3 fc1 sc0 ls0 ws0">A mental health condition, such as depression, </div>
          <div class="t m0 x36 h5 yd9 ff1 fs3 fc1 sc0 ls0 ws0">schizophrenia or anxiety disorder</div>

          <div class="t m0 x36 h5 ye8 ff1 fs3 fc1 sc0 ls0 ws0">A physical impairment or mobility issue, such as </div>
          <div class="t m0 x36 h5 ye9 ff1 fs3 fc1 sc0 ls0 ws0">difficulty using arms or using a wheelchair or </div>
          <div class="t m0 x36 h5 yea ff1 fs3 fc1 sc0 ls0 ws0">crutches</div>

          <div class="c x29 yef wd h16" id="disabilit_oneDiv">
            <div class="t m0 x3b hb yf0 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x29 yf1 wd h16" id="glassesDiv">
            <div class="t m0 x3b hb yf0 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x29 yf2 wd h16" id="disorderDiv">
            <div class="t m0 x3b hb yf0 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x29 yf3 wd h16" id="impairmentDiv">
            <div class="t m0 x3b hb yf0 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3c yf4 we h17" id="disability_twoDiv">
            <div class="t m0 x3b hb yf5 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3c yf6 we h17" id="dyslexiaDiv">
            <div class="t m0 x3b hb yf5 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3c yf7 we h17" id="epilepsyDiv">
            <div class="t m0 x3b hb yf5 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3d yf6 we h17" id="mentalDiv">
            <div class="t m0 x3b hb yf5 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3d yf2 we h17" id="wheelchaiDiv">
            <div class="t m0 x3b hb yf5 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3d yf4 we h17" id="physicalDiv">
            <div class="t m0 x3b hb yf5 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var hard_disability = "{{ $application->hard_disability }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('disabilit_oneDiv').style.display = 'none';
            document.getElementById('glassesDiv').style.display = 'none';
            document.getElementById('disorderDiv').style.display = 'none';
            document.getElementById('impairmentDiv').style.display = 'none';
            document.getElementById('disability_twoDiv').style.display = 'none';
            document.getElementById('dyslexiaDiv').style.display = 'none';
            document.getElementById('epilepsyDiv').style.display = 'none';
            document.getElementById('mentalDiv').style.display = 'none';
            document.getElementById('wheelchaiDiv').style.display = 'none';
            document.getElementById('physicalDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (hard_disability === 'I have no known disability') {
              document.getElementById('disabilit_oneDiv').style.display = 'block';
            } else if (hard_disability === 'Blind or a serious visual impairment uncorrected by glasses') {
              document.getElementById('glassesDiv').style.display = 'block';
            } else if (hard_disability === 'A social/communication impairment such as Aspergers syndrome/other autistic spectrum disorder') {
              document.getElementById('disorderDiv').style.display = 'block';
            } else if (hard_disability === 'A disability, impairment or medical condition that is not listed') {
              document.getElementById('impairmentDiv').style.display = 'block';
            } else if (hard_disability === 'I prefer not to say if I have a disability') {
              document.getElementById('disability_twoDiv').style.display = 'block';
            } else if (hard_disability === 'A specific learning difficulty such as dyslexia, dyspraxia or AD(H)D') {
              document.getElementById('dyslexiaDiv').style.display = 'block';
            } else if (hard_disability === 'A long-standing illness or health condition such as cancer, HIV, diabetes, chronic heart disease, or epilepsy') {
              document.getElementById('epilepsyDiv').style.display = 'block';
            } else if (hard_disability === 'A mental health condition, such as depression, schizophrenia or anxiety disorder') {
              document.getElementById('mentalDiv').style.display = 'block';
            } else if (hard_disability === 'A physical impairment or mobility issue, such as difficulty using arms or using a wheelchair or crutches') {
              document.getElementById('wheelchaiDiv').style.display = 'block';
            } else if (hard_disability === 'Deaf or a serious hearing impairment') {
              document.getElementById('physicalDiv').style.display = 'block';
            }
          </script>



          <div class="c x31 yf8 w5 hc" id="disableyesDiv">
            <div class="t m0 x1c hb y38 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x3e yf8 wb ha" id="disablenoDiv">
            <div class="t m0 x1c hb y34 ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var disabled_allowance = "{{ $application->disabled_allowance }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('disableyesDiv').style.display = 'none';
            document.getElementById('disablenoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (disabled_allowance === 'Yes') {
              document.getElementById('disableyesDiv').style.display = 'block';
            } else if (disabled_allowance === 'No') {
              document.getElementById('disablenoDiv').style.display = 'block';
            }
          </script>

        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>

      <!-- page 6 -->
      <div id="pf6" class="pf w0 h0" data-page-no="6">
        <div class="pc pc6 w0 h0"><img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg6.png')}}" />
          <div class="c x4 y102 w10 h19">
            <div class="t m0 x0 h8 y103 ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->last_college }}</div>
          </div>
          <div class="c x4 y104 w10 h19">
            <div class="t m0 x0 h8 y103 ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->ethnicity }}</div>
          </div>
          <div class="c x43 y105 w10 h19">
            <div class="t m0 x0 h8 y103 ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->country_residence }}</div>
          </div>

          <div class="c x5 y106 w5 hd" id="beencyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b y107 w5 hd" id="beencnoDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x44 y107 w5 hd" id="beencpreDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var been_care = "{{ $application->been_care }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('beencyesDiv').style.display = 'none';
            document.getElementById('beencnoDiv').style.display = 'none';
            document.getElementById('beencpreDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (been_care === 'Yes') {
              document.getElementById('beencyesDiv').style.display = 'block';
            } else if (been_care === 'No') {
              document.getElementById('beencnoDiv').style.display = 'block';
            } else if (been_care === 'Prefer not to say') {
              document.getElementById('beencpreDiv').style.display = 'block';
            }
          </script>

          <!-- Will you be working throughout your studies? -->
          <div class="c x4 y109 w5 hd" id="workingyesDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x1b y108 w5 hd" id="workingnoDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>

          <script>
            // Replace this with the dynamic value from your backend
            var working = "{{ $application->working }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('workingyesDiv').style.display = 'none';
            document.getElementById('workingnoDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (working === 'Yes') {
              document.getElementById('workingyesDiv').style.display = 'block';
            } else if (working === 'No') {
              document.getElementById('workingnoDiv').style.display = 'block';
            }
          </script>

          <!-- How will your tuition fees be paid? -->
          <div class="c x43 y10a w5 hd" id="studentfeeDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x4 y10b w5 hd" id="privatelyfeeDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x45 y32 w5 hd" id="grantfeeDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x46 y10b w5 hd" id="employerfeeDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <div class="c x46 y10c w5 hd" id="loansfeeDiv">
            <div class="t m0 x1c hb y3d ff4 fs3 fc1 sc0 ls0 ws0">✔</div>
          </div>
          <script>
            // Replace this with the dynamic value from your backend
            var tution_fees_from = "{{ $application->tution_fees_from }}"; // dynamic value

            // Hide all the divs initially
            document.getElementById('studentfeeDiv').style.display = 'none';
            document.getElementById('privatelyfeeDiv').style.display = 'none';
            document.getElementById('grantfeeDiv').style.display = 'none';
            document.getElementById('employerfeeDiv').style.display = 'none';
            document.getElementById('loansfeeDiv').style.display = 'none';

            // Show the relevant div based on the sex value
            if (tution_fees_from === 'Student loan (e.g. bank loan)') {
              document.getElementById('studentfeeDiv').style.display = 'block';
            } else if (tution_fees_from === 'Privately paid') {
              document.getElementById('privatelyfeeDiv').style.display = 'block';
            } else if (tution_fees_from === 'Grant/Scholarship') {
              document.getElementById('grantfeeDiv').style.display = 'block';
            } else if (tution_fees_from === 'Employer') {
              document.getElementById('employerfeeDiv').style.display = 'block';
            } else if (tution_fees_from === 'Student loans Company (SLC)') {
              document.getElementById('loansfeeDiv').style.display = 'block';
            }
          </script>

        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>





      <div id="pf7" class="pf w0 h0" data-page-no="7">
        <div class="pc pc7 w0 h0"><img class="bi x0 y0 w0 h0" alt="" src="{{ asset('public/ibcform/bg7.png')}}" />
          <div class="t m0 x47 h3 y10d ff2 fs0 fc2 sc0 ls0 ws0">Further Information and Documents</div>
          <div class="t m0 x47 h4 y10e ff1 fs2 fc0 sc0 ls0 ws0">Once you have submitted your application, you will be required to submit specified documents through the online Self </div>
          <div class="t m0 x47 h4 y10f ff1 fs2 fc0 sc0 ls0 ws0">Service Centre. For example, you will be required to submit proof of any qualification, an ID document and proof of </div>
          <div class="t m0 x47 h4 y110 ff1 fs2 fc0 sc0 ls0 ws0">address. These requirements will be clearly set out within the Self Service Centre.</div>
          <div class="t m0 x47 h3 y111 ff2 fs0 fc2 sc0 ls0 ws0">Contact Details and Data Protection</div>
          <div class="t m0 x48 h4 y112 ff1 fs2 fc0 sc0 ls0 ws0">If you want to get in touch with us, please contact:</div>
          <div class="t m0 x48 h4 y113 ff1 fs2 fc0 sc0 ls0 ws0"> </div>
          <div class="t m0 x48 h11 y114 ff2 fs2 fc0 sc0 ls0 ws0">International Business College Manchester</div>
          <div class="t m0 x48 h4 y115 ff1 fs2 fc0 sc0 ls0 ws0">11 Portland Street, Manchester, M1 3HU, UK</div>
          <div class="t m0 x48 h4 y116 ff1 fs2 fc0 sc0 ls0 ws0">enquiries@ibc-manchester.com</div>
          <div class="t m0 x48 h4 y117 ff1 fs2 fc0 sc0 ls0 ws0">+44 161 228 3607</div>
          <div class="t m0 x48 h4 y118 ff1 fs2 fc0 sc0 ls0 ws0">https://www.internationalbusinesscollege.co.uk/</div>
          <div class="t m0 x48 h4 y119 ff1 fs2 fc0 sc0 ls0 ws0">Email: <span class="fc1">enquiries@ibc-manchester.com</span></div>
          <div class="t m0 x48 h11 y11a ff2 fs2 fc0 sc0 ls0 ws0">Further Information and Documents</div>
          <div class="t m0 x48 h4 y11b ff1 fs2 fc0 sc0 ls0 ws0">Once you have submitted your application, you will be required to submit specified documents through the online Self Service </div>
          <div class="t m0 x48 h4 y11c ff1 fs2 fc0 sc0 ls0 ws0">Centre. For example, you will be required to submit proof of any qualification, an ID document and proof of address. These </div>
          <div class="t m0 x48 h4 y11d ff1 fs2 fc0 sc0 ls0 ws0">requirements will be clearly set out within the Self Service Centre..</div>
          <div class="t m0 x47 h3 y11e ff2 fs0 fc2 sc0 ls0 ws0">Declaration</div>
          <div class="t m0 x48 h4 y11f ff1 fs2 fc0 sc0 ls0 ws0">I certify that all of the information I have submitted as part of this application is truthful, complete and accurate to the best </div>
          <div class="t m0 x48 h4 y120 ff1 fs2 fc0 sc0 ls0 ws0">of my knowledge.</div>
          <div class="t m0 x48 h4 y121 ff1 fs2 fc0 sc0 ls0 ws0">I accept that, other than in accordance with the Admissions Policy, I cannot complain or appeal against the outcome of </div>
          <div class="t m0 x48 h4 y122 ff1 fs2 fc0 sc0 ls0 ws0">a selection decision.</div>
          <div class="t m0 x48 h4 y123 ff1 fs2 fc0 sc0 ls0 ws0">I acknowledge that <span class="ff2">IBC Manchester</span> reserves the right to withdraw any offer made if any of the information provided in </div>
          <div class="t m0 x48 h4 y124 ff1 fs2 fc0 sc0 ls0 ws0">or with this form is found to be missing or fraudulent.</div>
          <div class="t m0 x48 h4 y125 ff1 fs2 fc0 sc0 ls0 ws0">I authorise <span class="ff2">IBC Manchester</span> to contact my referee for the purpose of evaluating my application, and to contact UK </div>
          <div class="t m0 x48 h4 y126 ff1 fs2 fc0 sc0 ls0 ws0">Visas and Immigration regarding my immigration history and any other matters.</div>
          <div class="t m0 x48 h3 y127 ff2 fs0 fc0 sc0 ls0 ws0">Privacy Notice</div>
          <div class="t m0 x48 h4 y128 ff1 fs2 fc0 sc0 ls0 ws0">Our Privacy Notice concerns the processing of personal data of past, present and prospective students.</div>
          <div class="t m0 x48 h4 y129 ff1 fs2 fc0 sc0 ls0 ws0">The Privacy Notice explains how <span class="ff2">IBC Manchester</span> collects, uses and shares your personal data, and your rights in relation to </div>
          <div class="t m0 x48 h4 y12a ff1 fs2 fc0 sc0 ls0 ws0">the personal data we hold.</div>
          <div class="t m0 x48 h4 y12b ff1 fs2 fc0 sc0 ls0 ws0">I confirm that I have read and understood the Admissions Policy and Privacy Notice. </div>
          <div class="t m0 x49 h4 y12c ff1 fs2 fc0 sc0 ls0 ws0"> I certify the above:</div>
          <div class="t m0 x4a h4 y12d ff1 fs2 fc1 sc0 ls0 ws0">Signature</div>
          <div class="c y12d y12f w11 h18">
            <div class="t m0 x31 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->signature }}</div>
          </div>
          <div class="t m0 x4b h4 y12e ff1 fs2 fc1 sc0 ls0 ws0">Date</div>
          <div class="c x4c y12f w11 h18">
            <div class="t m0 x31 h8 yfa ff3 fs5 fc1 sc0 ls0 ws0">{{ $application->today_date }}</div>
          </div>
        </div>
        <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
      </div>
    </div>

    <div class="loading-indicator">

    </div>
  </div>
  <button id="saveAsPdfBtn">Save as PDF</button>
  <script>
    // Add event listener to the "Save as PDF" button
document.getElementById('saveAsPdfBtn').addEventListener('click', function() {
    // Trigger the browser's print dialog
    window.print();
});
  </script>
</body>

</html>