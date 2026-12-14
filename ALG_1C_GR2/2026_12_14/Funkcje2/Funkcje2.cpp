#include <iostream>
using namespace std;

int main()
{
	cout << "Typ: bool - rozmiar: " << sizeof(bool) << "B" << endl;
	cout << "Typ: char - rozmiar: " << sizeof(char) << "B" << endl;
	cout << "Typ: short - rozmiar: " << sizeof(short) << "B" << endl;
	cout << "Typ: int - rozmiar: "<< sizeof(int)<< "B" << endl;
	cout << "Typ: unsigned int - rozmiar: " << sizeof(unsigned int) << "B" << endl;
	cout << "Typ: long long - rozmiar: " << sizeof(long long) << "B" << endl;
	cout << "Typ: float - rozmiar: " << sizeof(float) << "B" << endl;
	cout << "Typ: double - rozmiar: " << sizeof(double) << "B" << endl;
	return 0;
}