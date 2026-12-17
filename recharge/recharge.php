<form id="reForm" class='proper-form'>
    <label for='re_number'>Phone Number:</label>
    <input type='number' name='phone' placeholder='Phone Number' class='re_number'>
    <label for='amount'>Amount:</label>
    <input type='number' name='amount' placeholder='Amount' class='amount'>
  <label for='custom_select'>Operator:</label>
	<select class='custom_select' name='operator'>
    <option selected>Operator</option>
    <option value='robi'>Robi</option>
    <option value='gp'>Grameen Phone</option>
    <option value='bl'>Banglalink</option>
    <option value='airtel'>Airtel</option>
    <option value='tk'>Teletalk</option>
    <option value='Skitto'>Skitto</option>
  </select>
  <label for='type'>Type:</label>
	<select name='type' class='type' class='custom-select text-white'>
    <option value='Prepaid' selected>Prepaid</option>
    <option value='Postpaid'>Postpaid</option>
  </select>
</form>
<input type='submit' id='Crazy_submit' onclick='reCharge()' name='submit' style="padding: 10px 27px;width:100%;" class="btn info" value='Submit'>
