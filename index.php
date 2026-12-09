<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Time Converter</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
    * { box-sizing: border-box; }

    body {
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    h1 { text-align: center; }

    .timeconvboxtitle { font-weight: bold; }

    .timekonverter {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        gap: 30px;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    #inputFieldsTimekonv,
		.button-timekonverter {
		flex: 0 1 auto;
		min-width: 0;
	}

    .input-timekonverter {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px;
    }

    input[id^="timeInput"] {
        width: 120px;
        height: 30px;
        margin: 0 5px;
    }

    .button-timekonverter {
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .button-timekonverter input[type="radio"] { margin: 7px 0; }

    .button-timekonverter .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .result-timekonverter {
        width: 100%;
        margin-top: 20px;
    }

    .result-block {
        padding: 10px;
        margin-bottom: 10px;
    }

    .evenris { background-color: white; }

    .oddris { background-color: #999999; }

    .result-line { overflow-wrap: anywhere; }

    .rules {
        width: 100%;
        text-align: center;
    }

    @media (max-width: 1023px) {
        .timekonverter {
            flex-direction: column;
            align-items: stretch;
            gap: 20px;
        }

        #inputFieldsTimekonv,
        .button-timekonverter {
            width: 100%;
            flex-basis: auto;
            align-items: center;
        }

        .input-timekonverter {
            justify-content: center;
            max-width: 100%;
        }

        .button-timekonverter input[type="radio"] { margin: 10px 0; }
    }
</style>
</head>
<body>

<h1>Time Converter</h1>

<div class="timekonverter">
    <div id="inputFieldsTimekonv">
        <span class="timeconvboxtitle">What to convert</span><br><br>
		<div class="input-timekonverter" id="inputContainer1">
            <label for="timeInput1">Time 1:</label>
            <input type="text" id="timeInput1" class="timetoconvert" maxlength="10" placeholder="Input time">
            <button type="button" class="addField">+</button>
        </div>
    </div>

    <div class="button-timekonverter">
        <span class="timeconvboxtitle">To which system to convert</span><br><br>
		<label><input type="radio" name="format" value="24ore" checked> 24-hour</label>
        <label><input type="radio" name="format" value="12ore"> 12-hour</label>
        <label><input type="radio" name="format" value="military"> Military Time</label>
        <label><input type="radio" name="format" value="all"> All</label>
        <div class="action-buttons">
            <button id="convert">Convert</button>
            <button id="reset">Reset</button>
        </div>
    </div>
</div>

<div id="result" class="result-timekonverter"></div>

<div class="rules">
    <h4>What is it?</h4>
    The &laquo;Time Converter&raquo; is a digital tool that allows you to convert a time written in any officially recognised time format into any other time format.<br>
    <h4>What are the different time formats?</h4>
    There are three officially recognised ways of writing the time:<br>
    1)&nbsp;The 24-hour clock divides the day into 24 hours, starting at midnight and ending at the following midnight. Accordingly, the time is written in the format hh:mm (hh stands for hours and mm for minutes). Examples: 00:27, 02:15, 13:25, 23:38. The day begins at midnight (00:00) and ends one minute after 23:59, at the following midnight.<br>
    2)&nbsp;The 12-hour clock divides the day into two 12-hour periods: from midnight to noon and from noon to the following midnight. Accordingly, the time is written in the format hh:mm (hours:minutes), followed by AM (ante meridiem, before noon) or PM (post meridiem, after noon). Examples: 12:27 AM, 2:15 AM, 1:25 PM, 11:38 PM. The day begins at midnight (12:00 AM) and ends one minute after 11:59 PM.<br>
    3)&nbsp;Military Time is a timekeeping system used by the United States Armed Forces. It is almost identical to the 24-hour clock, with just two differences: the separator between hours and minutes is omitted, and a leading zero must be used for single-digit hours (that is, for times between midnight and 9:59 AM). A letter indicating the time zone is also often added at the end. Examples: 0027R, 0215R, 1325R, 2338R. The day begins at midnight (0000) and ends one minute after 2359.<br>
    <h4>How does the time conversion work?</h4>
    Time conversion from one format to another follows a straightforward logic (and, in some cases, simple arithmetic) based on an understanding of the three timekeeping systems:<br>
    &ndash;&nbsp;24-hour clock &rarr; 12-hour clock: if the hour is less than 12, use AM; if the hour is greater than 12, subtract 12 and use PM; if the hour is exactly 12, use PM. Midnight (00:00) is represented as 12:00 AM;<br>
    &ndash;&nbsp;12-hour clock &rarr; 24-hour clock: if the time ends in PM, add 12 to the hour (unless it is already 12); if it ends in AM, leave the hour unchanged, except for 12 AM, which becomes 00. Remove the AM/PM indicator;<br>
    &ndash;&nbsp;24-hour clock &rarr; Military Time: remove the colon between hours and minutes and add a leading zero if the resulting number contains only three digits;<br>
    &ndash;&nbsp;Military Time &rarr; 24-hour clock: remove the optional final time-zone letter and insert a colon before the last two digits;<br>
    &ndash;&nbsp;12-hour clock &rarr; Military Time: if the time ends in PM, add 12 to the hour (unless it is already 12); if it ends in AM, leave the hour unchanged, except for 12 AM, which becomes 00. Remove the AM/PM indicator and the colon between hours and minutes;<br>
    &ndash;&nbsp;Military Time &rarr; 12-hour clock: if the hour is less than 12, use AM; if the hour is greater than 12, subtract 12 and use PM; if the hour is exactly 12, use PM. Midnight (0000) is represented as 12:00 AM. Always insert a colon between hours and minutes.<br><br>
    Military Time may include a final letter identifying the time zone. The converter recognises the letters A–I, K–M, N–Y and Z (J is not used). Where the letter is recognised, the corresponding UTC offset and time-zone name are also displayed in the 24-hour and 12-hour results. For example, 1430B is converted to 14:30 UTC+02:00 (Bravo Time Zone) and 2:30 PM UTC+02:00 (Bravo Time Zone).<br><br>
    Time Converter by <a href="https://eugigufo.net/en/">Eugi Gufo</a>
</div>

<script>
$(document).ready(function() {
    let inputFieldCount = 1;

    // Adds a new input field.
    function addInputField() {
        inputFieldCount++;

        // The + button remains only next to the last field.
        $('.addField').remove();

        $('#inputFieldsTimekonv').append(`
            <div class="input-timekonverter" id="inputContainer${inputFieldCount}">
                <label for="timeInput${inputFieldCount}">Time ${inputFieldCount}:</label>
                <input type="text" id="timeInput${inputFieldCount}" maxlength="10" placeholder="Input time">
                <button type="button" class="addField">+</button>
            </div>
        `);

    }

    // Delegated handling: this also works for dynamically added buttons.
    $('#inputFieldsTimekonv').on('click', '.addField', addInputField);

    // Converts the times entered.
    $('#convert').on('click', function() {
        $('#result').empty();

        const format = $("input[name='format']:checked").val();
        const formatLabels = {
            '24ore': '24 ore',
            '12ore': '12 ore',
            'military': 'Military Time'
        };
        const results = new Array(inputFieldCount);
        let pendingRequests = 0;

        // It protects the values entered before inserting them into the HTML markup.
        function escapeHtml(value) {
            return $('<div>').text(String(value)).html();
        }

        function renderResults() {
            $('#result').append('<h2>The results of the conversion of:</h2>');
            $('#result').append(results.join(''));
        }

        for (let i = 1; i <= inputFieldCount; i++) {
            const timeInput = $(`#timeInput${i}`).val().trim();
            const bgColorClass = (i % 2 === 0) ? 'oddris' : 'evenris';
            const safeInput = escapeHtml(timeInput);

            if (!timeInput) {
                results[i - 1] = `
                    <div class="result-block ${bgColorClass}">
                        Field ${i} is empty.<br><br>
                    </div>
                `;
                continue;
            }

            pendingRequests++;

            $.ajax({
                url: 'convert.php',
                type: 'POST',
                dataType: 'json',
                data: { timeInput: timeInput, format: format }
            }).done(function(response) {
                if (!response || response.error) {
                    const errorMessage = response && response.error
                        ? escapeHtml(response.error)
                        : 'Invalid response from the server.';

                    results[i - 1] = `
                        <div class="result-block ${bgColorClass}">
                            Error in field ${i}: ${errorMessage}<br><br>
                        </div>
                    `;
                    return;
                }

                if (format === 'all') {
                    results[i - 1] = `
                        <div class="result-block ${bgColorClass}">
                            ... time ${i} (${safeInput}):<br>
                            <div class="result-timekonverter" style="margin-left: 20px;">
                                <div class="result-line">24-hour system: ${escapeHtml(response['24ore'] ?? '')}</div>
                                <div class="result-line">12-hour system: ${escapeHtml(response['12ore'] ?? '')}</div>
                                <div class="result-line">Military time: ${escapeHtml(response['military'] ?? '')}</div>
                            </div>
                            <br>
                        </div>
                    `;
                } else {
                    results[i - 1] = `
                        <div class="result-block ${bgColorClass}">
                            ... time ${i} (${safeInput}):<br>
                            <div class="result-timekonverter" style="margin-left: 20px;">
                                <div class="result-line">System ${formatLabels[format]}: ${escapeHtml(response[format] ?? '')}</div>
                            </div>
                            <br>
                        </div>
                    `;
                }
            }).fail(function(jqXHR, textStatus) {
                const message = textStatus === 'parsererror'
                    ? 'The server returned an invalid response.'
                    : 'Error in the request to the server.';

                results[i - 1] = `
                    <div class="result-block ${bgColorClass}">
                        Error in field ${i}: ${message}<br><br>
                    </div>
                `;
            }).always(function() {
                pendingRequests--;
                if (pendingRequests === 0) {
                    renderResults();
                }
            });
        }

        // If there are no queries (all fields are empty), display the messages anyway.
        if (pendingRequests === 0) {
            renderResults();
        }
    });

    // Reset the module to its default state.
    $('#reset').on('click', function() {
        inputFieldCount = 1;
        $('#inputFieldsTimekonv').html(`
            <div class="input-timekonverter" id="inputContainer1">
                <label for="timeInput1">Time 1:</label>
                <input type="text" id="timeInput1" class="timetoconvert" maxlength="10" placeholder="Input time">
                <button type="button" class="addField">+</button>
            </div>
        `);

        $("input[name='format'][value='24ore']").prop('checked', true);
        $('#result').empty();
    });
});
</script>

</body>
</html>