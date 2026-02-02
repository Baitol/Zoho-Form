<script setup>
import { reactive, ref } from "vue";
import axios from "axios";
import { isValidPhoneNumber } from "libphonenumber-js";
import ErrorLabel from "./ErrorLabel.vue";
import dayjs from "dayjs";
const today = new Date().toISOString().split("T")[0];
const submitStatus = reactive({
  success: "",
  error: "",
});
const errors = reactive({
  account: {
    name: "",
    website: "",
    phone: "",
  },
  deals: [],
});

const form = reactive(getEmptyForm());

function getEmptyForm() {
  return {
    account: {
      name: "",
      website: "",
      phone: "",
    },
    deals: [
      {
        name: "",
        stage: "",
        closing_date: "",
      },
    ],
  };
}
function resetForm() {
  const emptyForm = getEmptyForm();

  form.account.name = emptyForm.account.name;
  form.account.website = emptyForm.account.website;
  form.account.phone = emptyForm.account.phone;

  form.deals.splice(0, form.deals.length, ...emptyForm.deals);
}
function resetErrors() {
  errors.account.name = "";
  errors.account.website = "";
  errors.account.phone = "";
  errors.deals = [];
}
function checkForm() {
  let isValid = true;

  errors.account.name = "";
  errors.account.website = "";
  errors.account.phone = "";
  errors.deals = [];

  if (!form.account.name.trim()) {
    errors.account.name = "Name is required";
    isValid = false;
  }
  if (form.account.website && !isValidUrl(form.account.website)) {
    errors.account.website = "Invalid website URL";
    isValid = false;
  }
  if (form.account.phone && !isValidPhoneNumber(form.account.phone)) {
    errors.account.phone = "Invalid phone";
    isValid = false;
  }
  form.deals.forEach((deal, index) => {
    const dealErrors = {
      name: "",
      stage: "",
      closing_date: "",
    };

    if (!deal.name.trim()) {
      dealErrors.name = "Deal name is required";
      isValid = false;
    }

    if (!deal.stage) {
      dealErrors.stage = "Stage is required";
      isValid = false;
    }

    if (!deal.closing_date) {
      dealErrors.closing_date = "Closing date is required";
      isValid = false;
    } else if (dayjs(deal.closing_date).isBefore(dayjs(), "day")) {
      dealErrors.closing_date = "Closing date cannot be in the past";
      isValid = false;
    }

    errors.deals[index] = dealErrors;
  });
  return isValid;
}
function isValidUrl(url) {
  try {
    new URL(url);
    return true;
  } catch {
    return false;
  }
}
function addDeal() {
  console.log("addDeal");
  form.deals.push({
    name: "",
    stage: "",
    closing_date: "",
  });
}

function removeDeal(index) {
  form.deals.splice(index, 1);
}

async function submitForm() {
  submitStatus.success = "";
  submitStatus.error = "";
  let isValid = checkForm();
  if (isValid) {
    try {
      const response = await axios.post("http://127.0.0.1:8000/api/zoho/submitForm", form);

      console.log(response.data);
      submitStatus.success = "Form was submitted successfully ✅";
      resetForm();
      resetErrors();
    } catch (error) {
      submitStatus.error = "Something went wrong. Please try again ❌";
    }
  }

}
</script>
<template>
  <div class="container mt-5">
    <div v-if="submitStatus.success" class="alert alert-success mt-4">
      {{ submitStatus.success }}
    </div>
    <div v-if="submitStatus.error" class="alert alert-danger mt-4">
      {{ submitStatus.error }}
    </div>
    <div class="card p-4 shadow">
      <h3 class="mb-4">Create Account & Deals</h3>

      <form @submit.prevent="submitForm">
        <div class="mb-3">
          <label class="form-label">Company name</label>
          <input v-model="form.account.name" class="form-control" />
          <span v-if="errors.account.name">
            <ErrorLabel :text="errors.account.name" />
          </span>
        </div>

        <div class="mb-3">
          <label class="form-label">Website</label>
          <input v-model="form.account.website" class="form-control" />
          <span v-if="errors.account.website">
            <ErrorLabel :text="errors.account.website" />
          </span>
        </div>

        <div class="mb-4">
          <label class="form-label">Phone</label>
          <input v-model="form.account.phone" class="form-control" />
          <span v-if="errors.account.phone">
            <ErrorLabel :text="errors.account.phone" />
          </span>
        </div>

        <h5>Deals</h5>

        <div v-for="(deal, index) in form.deals" :key="index" class="border rounded p-3 mb-3">
          <div>
            <div></div>
            <input v-model="deal.name" class="form-control mb-3" placeholder="Deal name" />
            <span v-if="errors.deals[index]?.name" class="form mb-2">
              <ErrorLabel :text="errors.deals[index].name" />
            </span>
            <select v-model="deal.stage" class="form-select mb-3">
              <option disabled value="">Select stage</option>
              <option>Qualification</option>
              <option>Needs Analysis</option>
              <option>Proposal</option>
              <option>Negotiation</option>
              <option>Closed Won</option>
            </select>
            <span v-if="errors.deals[index]?.stage">
              <ErrorLabel :text="errors.deals[index].stage" />
            </span>
            <input v-model="deal.closing_date" type="date" class="form-control mb-3" :min="today" requred />
            <span v-if="errors.deals[index]?.closing_date">
              <ErrorLabel :text="errors.deals[index].closing_date" />
            </span>
          </div>
          <button type="button" class="btn btn-outline-danger btn-sm mt-2" @click="removeDeal(index)">
            Remove
          </button>
        </div>

        <button type="button" class="btn btn-secondary me-2" @click="addDeal">
          + Add deal
        </button>

        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</template>
