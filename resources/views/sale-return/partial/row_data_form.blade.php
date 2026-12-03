<input type="hidden" name="tra_id" id="tra_id" value="">
                    <input type="hidden" name="status" id="purchase-status">
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-md-4">
                                <label for="referenceNo">Invoice No</label>
                                <input class="form-control"  type="text" id="referenceNo" name="ref_no" readonly value="{{ $transaction->ref_no ?? ''}}" style="height:50px;font-size:18px;">
                            </div>
                            <div class="col-md-4">
                                <label for="datepicker">Customer :</label><br>
                                <span id="customer_name"></span>
                            </div>
                        </div>
                        <input type="hidden" name="return_id[]" value="" id="purchase_return">
                        <div style="margin-top: 20px;">
                            <div class="customer-table">
                                <table  id="purchase_entry_table" class="table table-condensed table-bordered table-th-green text-center table-striped">
                                    <thead class="tble-head">
                                        <tr>
                                            <th width="5%"></th>
                                            <th width="20%">Product</th>
                                            <th width="10%">Qty</th>
                                            <th width="10%">Ret. Qty</th>
                                            <th width="10%">Sale Price</th>
                                            
                                            <th  width="7%">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                    
                                    </tbody>
                                </table>
                                
                            </div>
                        </div>

                        <div class="row" style="margin-top: 20px;">
                            <div class="col-md-6" style="padding: 20px;">
                                <div>
                                    <label style="width: 40%;" for="returnType">Note</label>
                                    <textarea class="form-control" placeholder="Note..." name="details" id="" cols="30"
                                        rows="4"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6" style="background-color: #f9f9f9; border-radius: 5px; padding: 20px;">
                                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 10px;">
                                    <label style="width: 30%;" for="returnType">Sub Total</label>
                                    <span id="total_subtotal_return" class="display_currency"></span>
									<!-- This is total before purchase tax-->
                                    
									<input type="hidden" id="total_subtotal_input_return" value=0  name="total_before_tax">
                                    <!-- <input type="text" class="form-control" > -->
                                </div>
                                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 10px;">
                                    <label style="width: 30%;" for="returnType">Tax (18%)</label>
                                    <span id="total_tax" class="display_currency"></span>
									
                                    <input type="hidden" class="form-control" id="total_tax" name="tax_amount">
                                </div>

                                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 10px;">
                                    <label style="width: 30%;" for="returnType">Grand Total</label>
                                    <span id="total_return" class="display_currency"></span>
                                    {!! Form::hidden('final_total', 0 , ['id' => 'grand_total_hidden_return']); !!}
									
                                    <!-- <input type="text" class="form-control" > -->
                                </div>
                                
                                
                            </div>
                        </div>
