@extends('layouts.app')

@section('content')

@if(session('message'))
    <div class="alert alert-info">
        {{ session('message') }}
    </div>
@else

    <div class="content-wrapper">

        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">



                        <h3 class="font-weight-bold text-primary">BTCS Education Loan Application Form</h3>
                        <p class="text-muted">Note: You may submit this application only once. Please review all details carefully before submitting.</p>
                        <hr>



                        <!-- Step Indicator -->
                        <div class="step-indicator mb-4">
                            <div class="step-item active">PAGE 1</div>
                            <div class="step-item">PAGE 2</div>
                            <div class="step-item">PAGE 3</div>
                            <div class="step-item">PAGE 4</div>
                            <div class="step-item">PAGE 5</div>
                            <div class="step-item">PAGE 6</div>
                            <div class="step-item">PAGE 7</div>
                        </div>

                        <form id="loanForm" action="{{ route('loan.store') }}" method="POST">
                            @csrf

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Personal Information & Target University</h4>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-12">
                                        <label for="university" class="font-weight-bold text-primary">Target University for Loan Application</label>
                                        <select name="university" id="university" class="form-control" required style="color: #495057;">
                                            <option value="" disabled selected>Select Target University</option>
                                            <option value="IBC Manchester">IBC Manchester</option>
                                            <option value="University 1">University 1</option>
                                            <option value="University 2">University 2</option>
                                            <option value="University 3">University 3</option>
                                            <option value="University 4">University 4</option>
                                            <option value="University 5">University 5</option>
                                            <option value="University 6">University 6</option>
                                            <option value="University 7">University 7</option>
                                            <option value="University 8">University 8</option>
                                            <option value="University 9">University 9</option>
                                            <option value="University 10">University 10</option>
                                        </select>
                                        <p class="text-muted small">Select the university institution you are applying to for this loan application.</p>
                                    </div>
                                </div>
                                <div class="form-row mb-3">
                                    <div class="form-group col-md-2">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $user->title ?? '') }}" required>
                                        <p>(Mr/Mrs/Miss/etc)</p>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="firstname">First Name</label>
                                        <input type="text" name="firstname" id="firstname" class="form-control" value="{{ old('firstname', $user->firstname ?? (explode(' ', $user->name)[0] ?? '')) }}" required>
                                        <p>(As shown on Photo ID)</p>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="surname">Surname</label>
                                        <input type="text" name="surname" id="surname" class="form-control" value="{{ old('surname', $user->surname ?? (explode(' ', $user->name)[1] ?? '')) }}" required>
                                        <p>(As shown on Photo ID)</p>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-6">
                                        <label for="previous_surname">Previous surname at 16th birthday</label>
                                        <input type="text" name="previous_surname" id="previous_surname"
                                            class="form-control">
                                        <p>(if applicable)</p>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="preferred_name">What is your preferred first name?</label>
                                        <input type="text" name="preferred_name" id="preferred_name" class="form-control" value="{{ old('preferred_name', $user->firstname ?? $user->name) }}"
                                            required>
                                        <p>(First name, or name you prefer to be called)</p>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-6">
                                        <label for="dob">Date of Birth</label>
                                        <input type="date" name="dob" id="dob" class="form-control" value="{{ old('dob', $user->dob ?? '') }}" required>
                                        <p>(dd/mm/yyyy)</p>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="sex">What is your sex?</label>
                                        <select name="sex" id="sex" class="form-control" required>
                                            <option value="" disabled selected>Select</option>
                                            <option value="Male" {{ old('sex', $user->sex ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('sex', $user->sex ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option value="Other" {{ old('sex', $user->sex ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <p>Please use the sex recorded on legal documents</p>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-6">
                                        <label for="application_source">Application Source</label>
                                        <input type="text" name="application_source" id="application_source"
                                            value="Bubere Technology Consulting Services (BTCS)" class="form-control">
                                        <p>If you have not applied through an agent, or through one of our current students,
                                            select "Direct Applicant"</p>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="how_hear">How did you hear about us?</label>
                                        <select name="how_hear" id="how_hear" class="form-control" required>
                                            <option value="" disabled selected>Select</option>
                                            <option value="Agent">Agent</option>
                                            <option value="Student">Student</option>
                                            <option value="Social Media">Social Media</option>
                                            <option value="UCAS">UCAS</option>
                                            <option value="Friend">Friend</option>
                                        </select>
                                    </div>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Current or
                                    previous study at IBC Manchester</h4>
                                <div class="form-group col-md-6">
                                    <label for="manchester">Are you, or have you previously been, a student at IBC
                                        Manchester?</label>
                                    <select name="manchester" id="manchester" class="form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Current or Last
                                    School, College or University Attended</h4>
                                <div class="form-group col-md-6">
                                    <label for="last_school">Was the last School, College or University that you attended
                                        (at the time you will start the course) situated within the UK?</label>
                                    <select name="last_school" id="last_school" class="form-control">
                                        <option value="" disabled selected>Select</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Contact Details
                                    (Permanent Home Address)</h4>
                                <p>Please enter your permanent residence details here.</p>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-3">
                                        <label for="house_no">House Name/Number</label>
                                        <input type="text" name="house_no" id="house_no" class="form-control" value="{{ old('house_no', $user->house_no ?? '') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="street">Street</label>
                                        <input type="text" name="street" id="street" class="form-control" value="{{ old('street', $user->street ?? '') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="town_city">Town/City</label>
                                        <input type="text" name="town_city" id="town_city" class="form-control" value="{{ old('town_city', $user->town_city ?? '') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="post_code">Post Code</label>
                                        <input type="text" name="post_code" id="post_code" class="form-control" value="{{ old('post_code', $user->post_code ?? '') }}" required>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-3">
                                        <label for="country">Country</label>
                                        <input type="text" name="country" id="country" class="form-control" value="{{ old('country', $user->country ?? '') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="mobile">Mobile</label>
                                        <input type="tel" name="mobile" id="mobile" class="form-control" value="{{ old('mobile', $user->mobile ?? '') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="phone">Phone (Landline)</label>
                                        <input type="tel" name="phone" id="phone" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="term_time_address">Is your term-time address different to the above?</label>
                                    <select name="term_time_address" id="term_time_address" class="form-control">
                                        <option value="" disabled selected>Select</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                    <p>If you do not yet know your term time address, you will be able to update your
                                        details when you enroll or start the course</p>
                                </div>
                            </div>

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Course (Permanent
                                    Home Address)</h4>
                                <p>From the list below please select the type of course you are applying for.</p>
                                <p>If you need any information about the types of courses we offer, and the entry
                                    requirements, please visit our
                                    website <a href="https://www.ibc-manchester.com"
                                        target="_blank">www.ibc-manchester.com</a>
                                </p>

                                <div class="form-group col-md-6">
                                    <label for="course">Select your course:</label>
                                    <select name="course" id="course" class="form-control" required>
                                        <option value="" disabled selected>Select a course</option>
                                        <option value="International Foundation Diploma (L3)">International Foundation
                                            Diploma (L3)</option>
                                        <option value="Higher Nationals Business Management (L5)">Higher Nationals Business
                                            Management (L5)</option>
                                        <option value="Higher Nationals Computing (L5)">Higher Nationals Computing (L5)
                                        </option>
                                        <option value="Higher Nationals Hospitality Management (L5)">Higher Nationals
                                            Hospitality Management (L5)</option>
                                        <option value="Higher Nationals Petroleum Engineering (L5)">Higher Nationals
                                            Petroleum Engineering (L5)</option>
                                        <option value="Higher Nationals Mechanical Engineering (L5)">Higher Nationals
                                            Mechanical Engineering (L5)</option>
                                        <option value="Higher Nationals Electrical Engineering (L5)">Higher Nationals
                                            Electrical Engineering (L5)</option>
                                        <option value="Higher Nationals Health and Social Care (L5)">Higher Nationals Health
                                            and Social Care (L5)</option>
                                        <option value="Post-Graduate Diploma in Strategic Leadership & Management (L7)">
                                            Post-Graduate Diploma in Strategic Leadership & Management (L7)
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="course_start">Select the date you want to start the course:</label>
                                    <select name="course_start" id="course_start" class="form-control">
                                        <option value="" disabled selected>Select start date</option>
                                        <option value="September">September</option>
                                        <option value="January">January</option>
                                        <option value="April">April</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Nationality</h4>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-4">
                                        <label for="country_birth">What is your country of birth?</label>
                                        <input type="text" name="country_birth" id="country_birth" class="form-control" value="{{ old('country_birth', $user->country_birth ?? $user->country ?? '') }}"
                                            required>
                                        <p>For the purpose of this question, select United Kingdom if born in Channel Islands / Isle of Man.</p>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="nationality">What is your nationality?</label>
                                        <input type="text" name="nationality" id="nationality" class="form-control" value="{{ old('nationality', $user->nationality ?? '') }}"
                                            required>
                                        <p>Select your nationality as it appears in your passport.</p>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="dual_nationality">Dual Nationality</label>
                                        <input type="text" name="dual_nationality" id="dual_nationality"
                                            class="form-control">
                                        <p>If you have dual nationality, select your first nationality in the previous box
                                            and your second nationality here.</p>
                                    </div>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Date of Entry in
                                    the UK (If Applicable)</h4>
                                <p>If you are already living in the UK, please tell us the date when you first arrived in
                                    the UK.</p>
                                <div class="form-group col-md-4">
                                    <label for="dateofentry">Date of Entry [dd/mm/yyyy]</label>
                                    <input type="date" name="dateofentry" id="dateofentry" class="form-control">
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Right to Reside in
                                    the UK</h4>
                                <div class="form-group col-md-6">
                                    <label for="reside">If you have the right to reside in the UK, please mention your
                                        residential category.</label>
                                    <input type="text" name="reside" id="reside" class="form-control">
                                    <p>*If Applicable. Non-UK Nationals only</p>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Passport</h4>
                                <div class="form-group col-md-6">
                                    <label for="current_passport">Do you have a current passport?</label>
                                    <select name="current_passport" id="current_passport" class="form-control" required>
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">First Degree</h4>
                                <div class="form-group col-md-6">
                                    <label for="first_degree">Have you completed a first degree in the UK or any other
                                        country?</label>
                                    <select name="first_degree" id="first_degree" class="form-control">
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">5 GCSEs (Level 2),
                                    or Equivalent Level 2 Qualifications</h4>
                                <p>For all undergraduate degrees with a Foundation Year, you will be required to provide
                                    proof that you have 5 GCSEs or equivalent qualifications. If you do not have 5 GCSEs or
                                    equivalent qualifications, state "No" and you will be invited to complete our English
                                    language assessments and attend an interview (free of charge).</p>
                                <div class="form-group col-md-6">
                                    <label for="gcses">Do you have at least 5 GCSEs (Level 2), or equivalent Level 2
                                        qualifications, at Grade 4 (or C) or above?</label>
                                    <select name="gcses" id="gcses" class="form-control">
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <p>If you don't (and you do not require a student visa), you will be able to take our
                                    admissions assessments.</p>
                            </div>

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">
                                    GCSE English Language (Level 2), or Equivalent Level 2 Qualification
                                </h4>
                                <p>For all undergraduate degrees, you will be required to provide proof of your English
                                    language qualification. If you do not have a GCSE or equivalent qualification, state
                                    "NO" and you will be invited to complete our English language assessments and attend an
                                    interview (free of charge).</p>

                                <div class="form-group col-md-6">
                                    <label for="english_language">Do you have GCSE English Language, or an equivalent
                                        English Language Level 2 qualification, at Grade 4 (or C) or above?</label>
                                    <select name="english_language" id="english_language" class="form-control">
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Last School,
                                    College, or University Attended (at the time you will start the course)</h4>

                                <div class="form-group col-md-6">
                                    <label for="last_attended">Name of the last School, College or University attended at
                                        the time you start the course</label>
                                    <input type="text" name="last_attended" id="last_attended" class="form-control">
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-3">
                                        <label for="attend_street">Street</label>
                                        <input type="text" name="attend_street" id="attend_street" class="form-control">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="attend_city">City</label>
                                        <input type="text" name="attend_city" id="attend_city" class="form-control">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="attend_country">Country</label>
                                        <input type="text" name="attend_country" id="attend_country" class="form-control">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="attend_postcode">Post Code (UK Only)</label>
                                        <input type="text" name="attend_postcode" id="attend_postcode" class="form-control">
                                    </div>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Qualifications
                                    taken or to be taken (start with the highest qualification)</h4>
                                <p>Please select your qualification from the drop-down list. Select "other" if your
                                    qualification is not found or "I have no qualifications" if you do not have any
                                    qualifications or have lost your certificates.</p>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-2">
                                        <label for="qualification">Qualification 1</label>
                                        <input type="text" name="qualification" id="qualification" class="form-control"
                                            required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="awarding">Awarding Body</label>
                                        <input type="text" name="awarding" id="awarding" class="form-control" required>
                                        <p class="small">E.g., Pearson BTEC</p>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="subject">Subject</label>
                                        <input type="text" name="subject" id="subject" class="form-control" required>
                                        <p class="small">E.g., Business Studies</p>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="grade">Grade</label>
                                        <input type="text" name="grade" id="grade" class="form-control" required>
                                        <p class="small">Leave blank if you have not yet completed the qualification</p>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="qualif_year">Qualification Year</label>
                                        <input type="text" name="qualif_year" id="qualif_year" class="form-control"
                                            required>
                                        <p class="small">Year when you completed (or will complete) the Qualification</p>
                                    </div>
                                </div>

                                <p>Please fill in the details below if you would like to add an additional qualification:
                                </p>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-2">
                                        <label for="qualification_2">Qualification 2</label>
                                        <input type="text" name="qualification_2" id="qualification_2" class="form-control">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="awarding_2">Awarding Body</label>
                                        <input type="text" name="awarding_2" id="awarding_2" class="form-control">
                                        <p class="small">E.g., Pearson BTEC</p>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="subject_2">Subject</label>
                                        <input type="text" name="subject_2" id="subject_2" class="form-control">
                                        <p class="small">E.g., Business Studies</p>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="grade_2">Grade</label>
                                        <input type="text" name="grade_2" id="grade_2" class="form-control">
                                        <p class="small">Leave blank if you have not yet completed the Qualification</p>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="qualif_year_2">Qualification Year</label>
                                        <input type="text" name="qualif_year_2" id="qualif_year_2" class="form-control">
                                        <p class="small">Year when you completed (or will complete) the Qualification</p>
                                    </div>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Additional and
                                    Other Qualifications</h4>
                                <div class="form-group col-md-6">
                                    <label for="add_qualif_3">List any additional qualifications (or qualifications not
                                        found) in the box below:</label>
                                    <textarea name="add_qualif_3" id="add_qualif_3" class="form-control" rows="4"
                                        placeholder="Please provide additional qualification details here."></textarea>
                                </div>
                            </div>

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Reference details
                                    - General</h4>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-2">
                                        <label for="ref_title">Title </label>
                                        <input type="text" name="ref_title" id="ref_title" class="form-control">
                                        <p>(Mr/Mrs/Miss/etc)</p>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="ref_firstname">First Name</label>
                                        <input type="text" name="ref_firstname" id="ref_firstname" class="form-control">
                                        <p>(As shown on Photo ID)</p>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="ref_surname">Surname </label>
                                        <input type="text" name="ref_surname" id="ref_surname" class="form-control">
                                        <p>(As shown on Photo ID)</p>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-6">
                                        <label for="ref_email">Email</label>
                                        <input type="email" name="ref_email" id="ref_email" class="form-control">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="ref_phone">Phone</label>
                                        <input type="tel" name="ref_phone" id="ref_phone" class="form-control">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="ref_position">Position/Occupation</label>
                                        <input type="text" name="ref_position" id="ref_position" class="form-control">
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-6">
                                        <label for="ref_role">How does your referee know you?</label>
                                        <select name="ref_role" id="ref_role" class="form-control">
                                            <option value="" disabled selected>Select...</option>
                                            <option value="Manager">Manager</option>
                                            <option value="Colleague">Colleague</option>
                                            <option value="Teacher">Teacher</option>
                                            <option value="Careers Advisor">Careers Advisor</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="ref_other">If you stated "other" in the above box, please specify how
                                            your referee knows you</label>
                                        <input type="text" name="ref_other" id="ref_other" class="form-control">
                                    </div>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Disability</h4>
                                <p>We are fully committed to supporting students with an impairment, long-term health
                                    condition, mental health difficulty, or specific learning difficulty.</p>
                                <p>Declaring such a condition does not affect the academic selection process. The reason why
                                    we ask you to declare an impairment, long-term health condition, mental health
                                    difficulty, or specific learning difficulty is to ensure our Disability and Wellbeing
                                    Team can provide you with any support that you may require.</p>
                                <p>You can email our Disability and Wellbeing Team if you want to find out more about how we
                                    can support you or if you want to have a confidential discussion before or after
                                    submitting an application.</p>

                                <div class="form-group col-md-6">
                                    <label for="hard_disability">Do you have an impairment that has a substantial impact on
                                        your ability to carry out day-to-day activities? Please select all that
                                        apply</label>
                                    <select name="hard_disability" id="hard_disability" class="form-control">
                                        <option value="" disabled selected>Select...</option>
                                        <option value="I have no known disability">I have no known disability</option>
                                        <option value="I prefer not to say if I have a disability">I prefer not to say if I
                                            have a disability</option>
                                        <option value="Deaf or a serious hearing impairment">Deaf or a serious hearing
                                            impairment</option>
                                        <option value="Blind or a serious visual impairment uncorrected by glasses">Blind or
                                            a serious visual impairment uncorrected by glasses</option>
                                        <option
                                            value="A specific learning difficulty such as dyslexia, dyspraxia or AD(H)D">A
                                            specific learning difficulty such as dyslexia, dyspraxia or AD(H)D</option>
                                        <option
                                            value="A mental health condition, such as depression, schizophrenia or anxiety disorder">
                                            A mental health condition, such as depression, schizophrenia or anxiety disorder
                                        </option>
                                        <option
                                            value="A social/communication impairment such as Aspergers syndrome/other autistic spectrum disorder">
                                            A social/communication impairment such as Asperger's syndrome/other autistic
                                            spectrum disorder</option>
                                        <option
                                            value="A long-standing illness or health condition such as cancer, HIV, diabetes, chronic heart disease, or epilepsy">
                                            A long-standing illness or health condition such as cancer, HIV, diabetes,
                                            chronic heart disease, or epilepsy</option>
                                        <option
                                            value="A physical impairment or mobility issue, such as difficulty using arms or using a wheelchair or crutches">
                                            A physical impairment or mobility issue, such as difficulty using arms or using
                                            a wheelchair or crutches</option>
                                        <option value="A disability, impairment or medical condition that is not listed">A
                                            disability, impairment or medical condition that is not listed</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Disabled Students'
                                    Allowance (DSA)</h4>

                                <div class="form-group col-md-6">
                                    <label for="disabled_allowance">Will you be in receipt of Disabled Students'
                                        Allowance?</label>
                                    <select name="disabled_allowance" id="disabled_allowance" class="form-control">
                                        <option value="" disabled selected>Select...</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                            </div>

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Tuition Fees and
                                    Funding</h4>
                                <p>If you are a Home student you may be able to access tuition fee and maintenance funding
                                    through the Student Loans Company.</p>
                                <p>Following the UK's departure from the EU, the rules have changed for EU students;
                                    eligibility depends upon your immigration status within the UK.</p>
                                <p>Full eligibility rules are available at: <a href="https://www.gov.uk/student-finance"
                                        target="_blank">www.gov.uk/student-finance</a></p>
                                <p>You can download the application forms for SLC funding at: <a
                                        href="https://www.gov.uk/student-finance-forms"
                                        target="_blank">www.gov.uk/student-finance-forms</a>, or you can apply online at: <a
                                        href="https://www.gov.uk/apply-online-for-student-finance"
                                        target="_blank">www.gov.uk/apply-online-for-student-finance</a></p>
                                <p>You also have the option to pay your full course fees privately and we have a range of
                                    payment plans available to suit your needs. For more information, please contact our
                                    Finance team: <a href="mailto:finance@ibc-manchester.com">finance@ibc-manchester.com</a>
                                </p>

                                <div class="form-group col-md-6">
                                    <label for="tution_fees_from">How will your tuition fees be paid?</label>
                                    <select name="tution_fees_from" id="tution_fees_from" class="form-control">
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Privately paid">Privately paid</option>
                                        <option value="Grant/Scholarship">Grant/Scholarship</option>
                                        <option value="Employer">Employer</option>
                                        <option value="Student loan (e.g. bank loan)">Student loan (e.g. bank loan)</option>
                                        <option value="Student loans Company (SLC)">Student loans Company (SLC)</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="working">Will you be working throughout your studies?</label>
                                    <select name="working" id="working" class="form-control">
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Equal
                                    Opportunities Monitoring Form</h4>
                                <p>We are committed to a policy of equal opportunities and are obliged to return equal
                                    opportunities data to the Higher Education Statistics Agency (HESA) annually. This
                                    information in this section is used solely for the purpose of monitoring and forms no
                                    part of the selection procedure. The Monitoring Form is anonymous and the information is
                                    separated from the Application Form and will not be made available to any member of
                                    staff involved in evaluating your application.</p>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-6">
                                        <label for="last_college">What was the last type of school or college you attended
                                            prior to starting the course?</label>
                                        <input type="text" name="last_college" id="last_college" class="form-control">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="ethnicity">What is your ethnicity or ethnic group?</label>
                                        <input type="text" name="ethnicity" id="ethnicity" class="form-control">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="country_residence">What is your normal country of residence prior to
                                            starting your course?</label>
                                        <input type="text" name="country_residence" id="country_residence"
                                            class="form-control">
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="been_care">Have you been in Care?</label>
                                    <select name="been_care" id="been_care" class="form-control">
                                        <option value="" disabled selected>Select an option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                        <option value="Prefer not to say">Prefer not to say</option>
                                    </select>
                                </div>

                                <p>Please state "Yes" to the above question if you have ever been in UK local authority care
                                    and living with foster carers or in a children's home for 3 months or more.</p>
                            </div>

                            <div class="form-step">
                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Further
                                    Information and Documents</h4>
                                <p>Once you have submitted your application, you will be required to submit specified
                                    documents through the online Self Service Centre. For example, you will be required to
                                    submit proof of any qualification, an ID document, and proof of address. These
                                    requirements will be clearly set out within the Self Service Centre.</p>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Declaration</h4>
                                <p>I certify that all of the information I have submitted as part of this application is
                                    truthful, complete, and accurate to the best of my knowledge.</p>
                                <p>I accept that, other than in accordance with the Admissions Policy, I cannot complain or
                                    appeal against the outcome of a selection decision.</p>
                                <p>I acknowledge that IBC Manchester reserves the right to withdraw any offer made if any of
                                    the information provided in or with this form is found to be missing or fraudulent.</p>
                                <p>I authorise IBC Manchester to contact my referee for the purpose of evaluating my
                                    application, and to contact UK Visas and Immigration regarding my immigration history
                                    and any other matters.</p>

                                <h4>Privacy Notice</h4>
                                <p>Our Privacy Notice concerns the processing of personal data of past, present, and
                                    prospective students. The Privacy Notice explains how IBC Manchester collects, uses, and
                                    shares your personal data, and your rights in relation to the personal data we hold.</p>
                                <p>I confirm that I have read and understood the Admissions Policy and Privacy Notice.</p>

                                <p>I certify the above:</p>

                                <div class="form-row mb-3">
                                    <div class="form-group col-md-4">
                                        <label for="signature">Signature</label>
                                        <input type="text" name="signature" id="signature" class="form-control" required>
                                        <p><i>Enter Your Name</i></p>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="today_date">Today's Date</label>
                                        <input type="date" name="today_date" id="today_date" class="form-control" required>
                                        <p>(dd/mm/yyyy)</p>
                                    </div>
                                </div>

                                <h4 class="mb-3" style="padding:10px; background:#ededed; color:#000000;">Contact
                                    Information</h4>
                                <p>If you want to get in touch with us, please contact:<br><br>
                                    <b>International Business College Manchester</b><br>
                                    11 Portland Street, Manchester, M1 3HU, UK<br>
                                    <a href="mailto:enquiries@ibc-manchester.com">enquiries@ibc-manchester.com</a><br>
                                    +44 161 228 3607<br>
                                    <a href="https://www.internationalbusinesscollege.co.uk/"
                                        target="_blank">https://www.internationalbusinesscollege.co.uk/</a><br>
                                </p>
                            </div>

                            <hr>
                            <!-- Navigation Buttons -->
                            <!-- Navigation Buttons -->
                            <div class="form-navigation mt-3">
                                <button type="button" class="previous btn btn-secondary"
                                    style="display: none;">Previous</button>
                                <button type="button" class="next btn btn-primary">Next</button>
                                <button type="submit" id="loanForm" class="btn btn-primary submit"
                                    style="display: none;">Submit Your
                                    Application</button>
                            </div>
                        </form>

                        <script>
                            let currentStep = 0;
                            const formSteps = document.querySelectorAll(".form-step");
                            const nextButton = document.querySelector(".next");
                            const previousButton = document.querySelector(".previous");
                            const submitButton = document.querySelector(".submit");
                            const stepItems = document.querySelectorAll(".step-item");

                            // Function to show the current step and update step indicator
                            function showStep(step) {
                                formSteps.forEach((stepDiv, index) => {
                                    stepDiv.style.display = index === step ? "block" : "none";
                                    stepItems[index].classList.toggle("active", index <= step);
                                });

                                // Show or hide navigation buttons based on the step
                                previousButton.style.display = step > 0 ? "inline-block" : "none";
                                nextButton.style.display = step < formSteps.length - 1 ? "inline-block" : "none";
                                submitButton.style.display = step === formSteps.length - 1 ? "inline-block" : "none";
                            }

                            // Show initial step
                            showStep(currentStep);

                            // Function to handle form validation
                            function validateStep(step) {
                                const currentFormStep = formSteps[step];
                                const inputs = currentFormStep.querySelectorAll("input[required], select[required]");
                                let allFilled = true;

                                // Remove previous error messages
                                currentFormStep.querySelectorAll(".invalid-feedback").forEach(msg => msg.remove());
                                currentFormStep.querySelectorAll("input, select").forEach(input => input.classList.remove("is-invalid"));

                                // Validate required inputs
                                inputs.forEach(input => {
                                    if (!input.value) {
                                        allFilled = false;
                                        input.classList.add("is-invalid");
                                        const errorMsg = document.createElement("div");
                                        errorMsg.className = "invalid-feedback";
                                        errorMsg.innerText = "This field is required.";
                                        input.parentNode.insertBefore(errorMsg, input.nextSibling);
                                    }
                                });

                                return allFilled;
                            }

                            // Next Button Click Event
                            nextButton.addEventListener("click", () => {
                                if (validateStep(currentStep)) {
                                    currentStep++;
                                    showStep(currentStep);
                                }
                            });

                            // Previous Button Click Event
                            previousButton.addEventListener("click", () => {
                                if (currentStep > 0) {
                                    currentStep--;
                                    showStep(currentStep);
                                }
                            });

                            // Submit Button Click Event with AJAX
                            submitButton.addEventListener("click", async (event) => {
                                event.preventDefault(); // Prevent default form submission

                                // Validate inputs on the last step
                                if (validateStep(formSteps.length - 1)) {
                                    try {
                                        const formData = new FormData(document.getElementById('loanForm'));
                                        const response = await fetch('{{ route('loan.store') }}', {
                                            method: 'POST',
                                            body: formData,
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                            }
                                        });

                                        if (response.ok) {
                                            const result = await response.json();
                                            Swal.fire({
                                                title: 'Success!',
                                                text: result.message,
                                                icon: 'success',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = "{{ route('loan.index') }}"; // Redirect if needed
                                            });
                                        } else {
                                            const result = await response.json();
                                            if (result.errors) {
                                                // Display the backend validation errors
                                                for (let field in result.errors) {
                                                    const input = document.querySelector(`[name="${field}"]`);
                                                    if (input) {
                                                        input.classList.add("is-invalid");
                                                        const errorMsg = document.createElement("div");
                                                        errorMsg.className = "invalid-feedback";
                                                        errorMsg.innerText = result.errors[field][0];
                                                        input.parentNode.insertBefore(errorMsg, input.nextSibling);
                                                    }
                                                }
                                            } else {
                                                Swal.fire({
                                                    title: 'Error!',
                                                    text: 'There was an issue submitting the form. Please try again.',
                                                    icon: 'error',
                                                    confirmButtonText: 'OK'
                                                });
                                            }
                                        }
                                    } catch (error) {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'There was an issue submitting the form. Please try again.',
                                            icon: 'error',
                                            confirmButtonText: 'OK'
                                        });
                                    }
                                }
                            });

                        </script>

                        <style>
                            .step-indicator {
                                display: flex;
                                margin-bottom: 20px;
                                justify-content: space-between;
                            }

                            .step-item {
                                width: calc(100% / 7);
                                padding: 15px;
                                background: linear-gradient(135deg, #e7f4e4, #c7e9c5);
                                /* Gradient background */
                                color: #333;
                                text-align: center;
                                position: relative;
                                border-radius: 10px;
                                /* More rounded corners */
                                font-weight: bold;
                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                                /* Subtle shadow for depth */
                                transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
                                /* Smooth transitions */
                            }

                            .step-item.active {
                                background: linear-gradient(135deg, #77b73c, #5f9e31);
                                /* Darker gradient for active step */
                                color: #fff;
                                transform: scale(1.05);
                                /* Slightly scale active step */
                                box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
                                /* Increased shadow for active step */
                            }

                            .step-item:not(:last-child)::after {
                                content: "";
                                position: absolute;
                                top: 50%;
                                /* Center vertically */
                                right: -20px;
                                width: 20px;
                                height: 2px;
                                background-color: #ddd;
                                /* Connecting line color */
                                transform: translateY(-50%);
                                /* Center line */
                                transition: background-color 0.3s;
                                /* Smooth transition for line color */
                            }

                            .step-item.active:not(:last-child)::after {
                                background-color: #1977b4;
                                /* Active line color */
                            }

                            .step-item:hover {
                                background: linear-gradient(135deg, #d0e9d0, #c1e4c1);
                                /* Lighter gradient on hover */
                                cursor: pointer;
                                /* Indicate hover state */
                                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                                /* Shadow on hover */
                            }

                            /* Optional: Add a subtle animation when switching steps */
                            @keyframes fadeIn {
                                from {
                                    opacity: 0;
                                }

                                to {
                                    opacity: 1;
                                }
                            }

                            .step-item {
                                animation: fadeIn 0.5s;
                                /* Fade-in animation */
                            }
                        </style>




                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection